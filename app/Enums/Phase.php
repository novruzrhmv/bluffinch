<?php

namespace App\Enums;

enum Phase: string
{
    case Lobby = 'lobby';
    case Writing = 'writing';
    case Picking = 'picking';
    case Reveal = 'reveal';
    case Finished = 'finished';
}
