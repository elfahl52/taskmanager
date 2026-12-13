<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ملخص يومي كل يوم 7 الصبح
Schedule::command('app:send-daily-briefings')
    ->dailyAt('07:00')
    ->timezone(config('app.timezone'))
    ->withoutOverlapping();

// تذكيرات المهام كل يوم 8 الصبح
Schedule::command('app:send-task-reminders')
    ->dailyAt('08:00')
    ->timezone(config('app.timezone'))
    ->withoutOverlapping();

// نصيحة يومية كل يوم 9 الصبح
Schedule::command('tips:send-daily')
    ->dailyAt('09:00')
    ->timezone(config('app.timezone'))
    ->withoutOverlapping();

// تذكير كل 4 ساعات (اختياري)
Schedule::command('tips:send-random')
    ->everyFourHours()
    ->withoutOverlapping();