<?php

/*
 * Pengganti mb_split() untuk PHP tanpa mbregex (mis. runtime Wasmer).
 * Laravel 12 memakainya di Str::studly(); tanpa ini setiap halaman menjadi 500.
 */
if (! function_exists('mb_split')) {
    function mb_split(string $pattern, string $string, int $limit = -1): array|false
    {
        $result = preg_split('~'.str_replace('~', '\~', $pattern).'~u', $string, $limit);

        return $result === false ? [$string] : $result;
    }
}
