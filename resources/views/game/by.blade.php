{{ match (true) {
    $answer->player === null => __('Written by the game.'),
    $answer->player->is($player) => __('Written by you.'),
    default => __('Written by :name.', ['name' => $answer->player->nickname]),
} }}
