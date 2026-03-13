<?php
// app/Exceptions/Handler.php - Tambahkan handling yang lebih baik

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontReport = [
        //
    ];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            if (app()->environment('production')) {
                Log::error($e->getMessage(), [
                    'exception' => get_class($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        });

        // Handle API exceptions
        $this->renderable(function (Throwable $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return $this->handleApiException($e);
            }
        });
    }

    private function handleApiException(Throwable $e)
    {
        $status = 500;
        $message = 'Terjadi kesalahan server';
        $errors = null;

        switch (true) {
            case $e instanceof ValidationException:
                $status = 422;
                $message = 'Validasi gagal';
                $errors = $e->errors();
                break;

            case $e instanceof ModelNotFoundException:
            case $e instanceof NotFoundHttpException:
                $status = 404;
                $message = 'Resource tidak ditemukan';
                break;

            case $e instanceof AuthenticationException:
                $status = 401;
                $message = 'Unauthenticated';
                break;

            case $e instanceof \Illuminate\Auth\Access\AuthorizationException:
                $status = 403;
                $message = 'Unauthorized';
                break;

            case $e instanceof \App\Exceptions\Auth\AccountInactiveException:
                $status = 403;
                $message = $e->getMessage();
                break;

            default:
                // Di production, jangan expose error details
                if (!app()->environment('production')) {
                    $message = $e->getMessage();
                }
                break;
        }

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'code' => $status
        ], $status);
    }
}
