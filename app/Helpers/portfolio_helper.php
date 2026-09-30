<?php

if (! function_exists('upload_url')) {
    function upload_url(?string $filename, string $folder = 'projects', ?string $fallback = null): string
    {
        $fallback ??= base_url('assets/img/fallback.svg');

        if ($filename === null || $filename === '') {
            return $fallback;
        }

        return base_url('uploads/' . trim($folder, '/') . '/' . ltrim($filename, '/'));
    }
}

if (! function_exists('site_initials')) {
    function site_initials(?string $name): string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'N_';
        }

        $parts = preg_split('/\s+/', $name) ?: [];
        if (count($parts) === 1) {
            return strtoupper(substr($parts[0], 0, 1)) . '_';
        }

        return strtoupper(substr($parts[0], 0, 1) . '_' . substr($parts[1], 0, 1));
    }
}

if (! function_exists('format_period')) {
    function format_period(?string $start, ?string $end = null): string
    {
        $startLabel = $start ? date('M Y', strtotime($start)) : '';
        $endLabel   = $end ? date('M Y', strtotime($end)) : 'Present';

        return trim($startLabel . ' — ' . $endLabel);
    }
}

if (! function_exists('skill_dots')) {
    function skill_dots(int $level, int $max = 5): string
    {
        $level = max(0, min($max, $level));
        $html  = '';

        for ($i = 1; $i <= $max; $i++) {
            $class = $i <= $level ? 'dot is-on' : 'dot';
            $html .= '<span class="' . $class . '"></span>';
        }

        return $html;
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        static $cache;

        if ($cache === null) {
            try {
                $cache = model(\App\Models\SettingsModel::class)->getMap();
            } catch (Throwable) {
                $cache = [];
            }
        }

        return $cache[$key] ?? $default;
    }
}
