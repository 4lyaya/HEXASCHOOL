<?php

if (!function_exists('get_course_level_badge')) {
    function get_course_level_badge($level)
    {
        $badges = [
            'beginner' => ['color' => 'green', 'label' => 'Pemula'],
            'intermediate' => ['color' => 'yellow', 'label' => 'Menengah'],
            'advanced' => ['color' => 'red', 'label' => 'Lanjutan'],
        ];

        return $badges[$level] ?? ['color' => 'gray', 'label' => ucfirst($level)];
    }
}

if (!function_exists('format_duration')) {
    function format_duration($minutes)
    {
        if (!$minutes) return '0 menit';

        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        if ($hours > 0) {
            return $hours . ' jam ' . ($mins > 0 ? $mins . ' menit' : '');
        }

        return $mins . ' menit';
    }
}

if (!function_exists('calculate_progress_percentage')) {
    function calculate_progress_percentage($completed, $total)
    {
        if ($total === 0) return 0;
        return round(($completed / $total) * 100);
    }
}
