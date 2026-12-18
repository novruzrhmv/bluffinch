<?php

use App\Models\Player;
use App\Models\Room;
use App\Services\Game;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Validation\ValidationException;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

[, $startsAt, $move, $id] = $argv;

if ($startsAt > microtime(true)) {
    time_sleep_until((float) $startsAt);
}

try {
    match ($move) {
        'join' => $app->make(Game::class)->join(Room::query()->findOrFail($id), $argv[4]),
        'play' => $app->make(Game::class)->playNow($argv[4], $id),
        'tick' => $app->make(Game::class)->tick(Player::query()->findOrFail($id)),
    };

    echo 'done';
} catch (ValidationException $refusal) {
    echo $refusal->getMessage();
}
