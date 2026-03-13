<?php

namespace App\Domains\Course\Services;

use App\Domains\Course\Models\Quiz;
use App\Domains\Course\Models\QuizAttempt;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Repositories\Contracts\QuizRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\QuizAttemptRepositoryInterface;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QuizService
{
    public function __construct(
        private QuizRepositoryInterface $quizRepository,
        private QuizAttemptRepositoryInterface $attemptRepository,
        private ProgressService $progressService
    ) {}

    /**
     * Get quiz by ID
     */
    public function getQuiz(int $id): ?Quiz
    {
        return $this->quizRepository->findById($id);
    }

    /**
     * Get quiz by lesson
     */
    public function getQuizByLesson(Lesson $lesson): ?Quiz
    {
        return $this->quizRepository->findByLesson($lesson->id);
    }

    /**
     * Create new quiz
     */
    public function createQuiz(array $data): Quiz
    {
        // Validate questions structure
        $this->validateQuestions($data['questions'] ?? []);

        return $this->quizRepository->create($data);
    }

    /**
     * Update quiz
     */
    public function updateQuiz(Quiz $quiz, array $data): bool
    {
        if (isset($data['questions'])) {
            $this->validateQuestions($data['questions']);
        }

        return $this->quizRepository->update($quiz, $data);
    }

    /**
     * Delete quiz
     */
    public function deleteQuiz(Quiz $quiz): bool
    {
        return $this->quizRepository->delete($quiz);
    }

    /**
     * Publish quiz
     */
    public function publishQuiz(Quiz $quiz): bool
    {
        return $this->quizRepository->publish($quiz);
    }

    /**
     * Unpublish quiz
     */
    public function unpublishQuiz(Quiz $quiz): bool
    {
        return $this->quizRepository->unpublish($quiz);
    }

    /**
     * Start quiz attempt
     */
    public function startAttempt(User $user, Quiz $quiz, Enrollment $enrollment): QuizAttempt
    {
        // Check if user can attempt
        if (!$quiz->canAttempt($user->id)) {
            throw new \Exception('Maximum attempts reached for this quiz');
        }

        // Get questions (shuffle if enabled)
        $questions = $quiz->questions;

        if ($quiz->shuffle_questions) {
            shuffle($questions);
        }

        // Shuffle options if enabled
        if ($quiz->shuffle_answers) {
            foreach ($questions as &$question) {
                if (isset($question['options']) && is_array($question['options'])) {
                    shuffle($question['options']);
                }
            }
        }

        return $this->attemptRepository->create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'course_id' => $enrollment->course_id,
            'lesson_id' => $quiz->lesson_id,
            'enrollment_id' => $enrollment->id,
            'questions' => $questions,
            'started_at' => now(),
        ]);
    }

    /**
     * Submit quiz attempt
     */
    public function submitAttempt(QuizAttempt $attempt, array $answers, ?int $timeTaken = null): QuizAttempt
    {
        if ($attempt->completed_at) {
            throw new \Exception('This attempt has already been completed');
        }

        DB::beginTransaction();

        try {
            $attempt->answers = $answers;
            $attempt->time_taken_seconds = $timeTaken;

            // Calculate score
            $this->calculateScore($attempt);

            $attempt->completed_at = now();
            $attempt->save();

            // Update lesson progress
            if ($attempt->enrollment) {
                $this->progressService->updateQuizProgress(
                    $attempt->enrollment,
                    $attempt->lesson,
                    $attempt->score,
                    $attempt->passed
                );
            }

            DB::commit();

            Log::info('Quiz attempt submitted', [
                'attempt_id' => $attempt->id,
                'user_id' => $attempt->user_id,
                'quiz_id' => $attempt->quiz_id,
                'score' => $attempt->score,
                'passed' => $attempt->passed
            ]);

            return $attempt->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Quiz submission failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Calculate score for attempt
     */
    private function calculateScore(QuizAttempt $attempt): void
    {
        $questions = $attempt->questions ?? [];
        $answers = $attempt->answers ?? [];

        $correctCount = 0;
        $totalPoints = 0;
        $earnedPoints = 0;
        $correctAnswers = [];

        foreach ($questions as $index => $question) {
            $points = $question['points'] ?? 1;
            $totalPoints += $points;

            $userAnswer = $answers[$index] ?? null;
            $correctAnswer = $question['correct_answer'] ?? null;

            $isCorrect = $this->isAnswerCorrect($question['type'] ?? 'multiple_choice', $userAnswer, $correctAnswer);

            if ($isCorrect) {
                $correctCount++;
                $earnedPoints += $points;
            }

            $correctAnswers[$index] = $correctAnswer;
        }

        $attempt->total_questions = count($questions);
        $attempt->correct_count = $correctCount;
        $attempt->incorrect_count = $attempt->total_questions - $correctCount;
        $attempt->score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;
        $attempt->passed = $attempt->score >= $attempt->quiz->passing_score;
        $attempt->correct_answers = $correctAnswers;
    }

    /**
     * Check if answer is correct based on question type
     */
    private function isAnswerCorrect(string $type, $userAnswer, $correctAnswer): bool
    {
        return match ($type) {
            'multiple_choice', 'true_false' => $userAnswer == $correctAnswer,
            'short_answer' => strtolower(trim($userAnswer)) == strtolower(trim($correctAnswer)),
            default => $userAnswer == $correctAnswer,
        };
    }

    /**
     * Get quiz results for user
     */
    public function getUserResults(User $user, Quiz $quiz): array
    {
        $attempts = $this->attemptRepository->getByUserAndQuiz($user->id, $quiz->id);

        $bestAttempt = $attempts->sortByDesc('score')->first();
        $latestAttempt = $attempts->sortByDesc('created_at')->first();

        return [
            'total_attempts' => $attempts->count(),
            'remaining_attempts' => $quiz->max_attempts > 0
                ? max(0, $quiz->max_attempts - $attempts->count())
                : -1,
            'best_score' => $bestAttempt?->score,
            'best_attempt' => $bestAttempt,
            'latest_attempt' => $latestAttempt,
            'has_passed' => $attempts->where('passed', true)->isNotEmpty(),
            'attempts' => $attempts,
        ];
    }

    /**
     * Get quiz statistics
     */
    public function getQuizStats(Quiz $quiz): array
    {
        return $this->quizRepository->getQuizStats($quiz->id);
    }

    /**
     * Validate questions structure
     */
    private function validateQuestions(array $questions): void
    {
        if (empty($questions)) {
            throw new \Exception('Quiz must have at least one question');
        }

        foreach ($questions as $index => $question) {
            if (!isset($question['question']) || empty($question['question'])) {
                throw new \Exception("Question #" . ($index + 1) . " must have a question text");
            }

            if (!isset($question['type']) || !in_array($question['type'], ['multiple_choice', 'true_false', 'short_answer'])) {
                throw new \Exception("Question #" . ($index + 1) . " has invalid type");
            }

            if (!isset($question['points']) || $question['points'] < 1) {
                throw new \Exception("Question #" . ($index + 1) . " must have points (minimum 1)");
            }

            if ($question['type'] === 'multiple_choice' && (!isset($question['options']) || count($question['options']) < 2)) {
                throw new \Exception("Question #" . ($index + 1) . " must have at least 2 options for multiple choice");
            }

            if (!isset($question['correct_answer'])) {
                throw new \Exception("Question #" . ($index + 1) . " must have a correct answer");
            }
        }
    }
}
