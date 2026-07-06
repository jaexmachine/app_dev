<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function asset_path($basePath, $path)
{
    return rtrim($basePath, '/') . '/' . ltrim($path, '/');
}

function money($value)
{
    return 'PHP ' . number_format((float) $value, 2);
}

function dormis_initials($name)
{
    $parts = preg_split('/\s+/', trim((string) $name));
    $initials = '';

    foreach ($parts as $part) {
        if ($part !== '') {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        if (strlen($initials) >= 2) {
            break;
        }
    }

    return $initials ?: 'D';
}

function status_key($status)
{
    return strtolower(str_replace(' ', '-', trim((string) $status)));
}

function status_badge($status)
{
    return '<span class="dormis-badge dormis-badge--' . e(status_key($status)) . '">' . e($status) . '</span>';
}

function percent_value($part, $total)
{
    if ((float) $total <= 0) {
        return 0;
    }

    return min(100, max(0, round(((float) $part / (float) $total) * 100)));
}

