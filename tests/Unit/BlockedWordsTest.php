<?php

use App\Services\BlockedWords;
use Tests\TestCase;

uses(TestCase::class);

it('catches blocked words however they are typed', function (string $text, string $locale) {
    expect(BlockedWords::areIn($text, $locale))->toBeTrue();
})->with([
    'plain' => ['a big fuck', 'en'],
    'longer form' => ['FUCKING goose', 'en'],
    'look-alike digits' => ['sh1t', 'en'],
    'symbols' => ['$hit', 'en'],
    'look-alike inside' => ['sh!t', 'en'],
    'punctuation after' => ['what a shit!', 'en'],
    'spaced out' => ['f u c k', 'en'],
    'stretched' => ['fuuuuck', 'en'],
    'invisible space inside' => ["f\u{200B}uck", 'en'],
    'full-width letters' => ['ｆｕｃｋ', 'en'],
    'azerbaijani' => ['Qəhbə', 'az'],
    'azerbaijani without its letters' => ['QEHBE', 'az'],
    'azerbaijani in an english room' => ['gicdıllaq', 'en'],
    'whole word of the room language' => ['göt', 'az'],
]);

it('leaves ordinary words alone', function (string $text, string $locale) {
    expect(BlockedWords::areIn($text, $locale))->toBeFalse();
})->with([
    'rude word inside a place name' => ['Scunthorpe', 'en'],
    'rude word inside a word' => ['a glass of grass', 'en'],
    'rude word across two words' => ['a fish it was', 'en'],
    'plain number' => ['455 sheep', 'en'],
    'bird' => ['blue tit', 'en'],
    'rude only in azerbaijani' => ['I am what I got', 'en'],
    'rude only in azerbaijani, as part of a word' => ['sikkə götür', 'az'],
    'emoji' => ['🦜', 'en'],
    'animal' => ['the wild ass', 'en'],
    'book' => ['Moby Dick', 'en'],
    'latin' => ['summa cum laude', 'en'],
    'biology' => ['it changes sex', 'en'],
    'town' => ['Heilbronn', 'en'],
]);
