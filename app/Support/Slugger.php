<?php

namespace App\Support;

use Illuminate\Support\Str;

class Slugger
{
    /** Membuat slug unik untuk model tertentu. */
    public static function unique(string $modelClass, string $text, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($text) ?: 'item', 90, '');
        $slug = $base;
        $i = 2;
        while ($modelClass::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
