<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Online orders left unpaid are cancelled (needs the scheduler: `php artisan schedule:work` locally).
Schedule::command('orders:expire-unpaid')->everyFifteenMinutes()->withoutOverlapping();
