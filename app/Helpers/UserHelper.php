<?php

if (!function_exists('get_user_initials')) {
    function get_user_initials($name)
    {
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }
        return substr($initials, 0, 2);
    }
}

if (!function_exists('get_user_avatar_url')) {
    function get_user_avatar_url($user)
    {
        if ($user->avatar) {
            return asset('storage/' . $user->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($user->name) .
            '&color=9333EA&background=EBF4FF';
    }
}

if (!function_exists('get_user_role_badge')) {
    function get_user_role_badge($role)
    {
        $colors = [
            'super-admin' => 'purple',
            'admin' => 'red',
            'instructor' => 'blue',
            'student' => 'green',
        ];

        $color = $colors[$role->slug] ?? 'gray';

        return '<span class="px-2 py-1 text-xs font-medium rounded-full bg-' . $color . '-100 text-' . $color . '-800">' . $role->name . '</span>';
    }
}
