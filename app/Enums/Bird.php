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

    public function label(): string
    {
        return match ($this) {
            self::Flamingo => __('Flamingo'),
            self::Heron => __('Heron'),
            self::Hoopoe => __('Hoopoe'),
            self::Kingfisher => __('Kingfisher'),
            self::Magpie => __('Magpie'),
            self::Owl => __('Owl'),
            self::Peacock => __('Peacock'),
            self::Pelican => __('Pelican'),
            self::Puffin => __('Puffin'),
            self::Robin => __('Robin'),
            self::Toucan => __('Toucan'),
            self::Woodpecker => __('Woodpecker'),
        };
    }
}
