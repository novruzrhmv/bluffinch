<?php

namespace App\Enums;

enum Bird: string
{
    case Flamingo = 'flamingo';
    case Heron = 'heron';
    case Hoopoe = 'hoopoe';
    case Kingfisher = 'kingfisher';
    case Magpie = 'magpie';
    case Owl = 'owl';
    case Peacock = 'peacock';
    case Pelican = 'pelican';
    case Puffin = 'puffin';
    case Robin = 'robin';
    case Toucan = 'toucan';
    case Woodpecker = 'woodpecker';

    public function label(?string $locale = null): string
    {
        return match ($this) {
            self::Flamingo => __('Flamingo', locale: $locale),
            self::Heron => __('Heron', locale: $locale),
            self::Hoopoe => __('Hoopoe', locale: $locale),
            self::Kingfisher => __('Kingfisher', locale: $locale),
            self::Magpie => __('Magpie', locale: $locale),
            self::Owl => __('Owl', locale: $locale),
            self::Peacock => __('Peacock', locale: $locale),
            self::Pelican => __('Pelican', locale: $locale),
            self::Puffin => __('Puffin', locale: $locale),
            self::Robin => __('Robin', locale: $locale),
            self::Toucan => __('Toucan', locale: $locale),
            self::Woodpecker => __('Woodpecker', locale: $locale),
        };
    }
}
