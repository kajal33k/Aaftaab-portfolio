<?php

namespace App\Support;

class YouTubeUrlParser
{
    public static function videoId(string $value): ?string
    {
        $value = trim($value);

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $value)) {
            return $value;
        }

        if (preg_match('/(?:youtube\.com\/watch\?.*v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/v\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{11})/', $value, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public static function handle(string $value): ?string
    {
        if (preg_match('/@([A-Za-z0-9._-]+)/', trim($value), $matches)) {
            return '@'.$matches[1];
        }

        return str_starts_with(trim($value), '@') ? trim($value) : null;
    }

    public static function channelId(string $value): ?string
    {
        $value = trim($value);

        if (preg_match('/^UC[a-zA-Z0-9_-]{22}$/', $value)) {
            return $value;
        }

        if (preg_match('/youtube\.com\/channel\/(UC[a-zA-Z0-9_-]{22})/', $value, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
