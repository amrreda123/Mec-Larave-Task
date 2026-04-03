<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule::command("notfication:send")
//         ->everySecond();

app(Schedule::class)->command("notfication:send")->everySecond()->sendOutputTo(storage_path("logs/notification.log"));
// php artisan Schedule:work