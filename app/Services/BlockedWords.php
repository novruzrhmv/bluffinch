<?php

namespace App\Services;

use App\Models\Answer;
use Illuminate\Support\Str;

class BlockedWords
{
    private const LOOK_ALIKES = ['0' => 'o', '1' => 'i', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '@' => 'a', '$' => 's', '!' => 'i'];

    /**
     * Read twice, with and without look-alikes, so "sh!t" and "shit!" are both caught.
     */
    public static function areIn(string $text, string $locale): bool
    {
        $words = [...explode(' ', self::simplify($text, true)), ...explode(' ', self::simplify($text, false))];
        $beginnings = array_map(Answer::normalize(...), config('blocked_words.beginnings'));
        $blocked = array_map(Answer::normalize(...), config("blocked_words.words.{$locale}", []));

        return array_intersect($words, $blocked) !== []
            || collect($words)->contains(fn (string $word) => Str::startsWith($word, $beginnings));
    }

    private static function simplify(string $text, bool $withLookAlikes): string
    {
        // Plain numbers stay numbers, otherwise "455" would read as a word.
        $text = ! $withLookAlikes ? $text : preg_replace_callback(
            '/\S*\pL\S*/u',
            fn (array $word) => strtr($word[0], self::LOOK_ALIKES),
            $text,
        );

        // "f u c k" and "fuuuck" become "fuck".
        return preg_replace(
            ['/\b(\pL) (?=\pL\b)/u', '/(\pL)\1{2,}/u'],
            '$1',
            Answer::normalize($text),
        );
    }
}
