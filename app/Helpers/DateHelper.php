<?php

if (!function_exists('format_date')) {
    function format_date($date, $format = 'd F Y')
    {
        if (!$date) return '-';
        return Carbon\Carbon::parse($date)->translatedFormat($format);
    }
}

if (!function_exists('time_ago')) {
    function time_ago($date)
    {
        if (!$date) return '-';
        return Carbon\Carbon::parse($date)->diffForHumans();
    }
}

if (!function_exists('get_age')) {
    function get_age($birthDate)
    {
        if (!$birthDate) return null;
        return Carbon\Carbon::parse($birthDate)->age;
    }
}
