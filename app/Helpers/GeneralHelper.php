<?php

if (!function_exists('generate_slug')) {
    function generate_slug($string, $separator = '-')
    {
        $string = trim($string);
        $string = strtolower($string);
        $string = preg_replace('/[^a-z0-9-]/', $separator, $string);
        $string = preg_replace('/-+/', $separator, $string);
        return trim($string, $separator);
    }
}

if (!function_exists('generate_random_code')) {
    function generate_random_code($length = 8, $prefix = '')
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $prefix . $code;
    }
}

if (!function_exists('mask_email')) {
    function mask_email($email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return $email;

        $parts = explode('@', $email);
        $name = $parts[0];
        $domain = $parts[1];

        $maskedName = substr($name, 0, 3) . str_repeat('*', max(0, strlen($name) - 3));

        return $maskedName . '@' . $domain;
    }
}
