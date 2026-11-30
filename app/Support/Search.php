<?php

namespace App\Support;

use Illuminate\Http\Request;

class Search
{
    public static function term(Request $request): string
    {
        return trim($request->string('q')->toString());
    }

    public static function like(string $term): string
    {
        return '%'.addcslashes($term, '%_\\').'%';
    }
}
