<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('model:prune')->hourly();

Artisan::command('reviewer:add {email}', function (string $email) {
    $password = $this->secret('Password for the report page, at least 12 characters');

    if (mb_strlen((string) $password) < 12) {
        $this->fail('The password needs at least 12 characters.');
    }

    User::query()->updateOrCreate(['email' => $email], ['name' => $email, 'password' => $password]);

    $this->info("{$email} can now open ".route('reports').'.');
})->purpose('Let someone read player reports');
