<?php

namespace App\Support;

final class PublicUrl
{
    public static function to(string $path = ''): string
    {
        return rtrim(config('app.url'), '/').'/'.ltrim($path, '/');
    }

    public static function current(): string
    {
        return self::to(request()->getPathInfo());
    }
}
