<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// 1 hafta boyunca hiç yorum almamış blogları otomatik sil
Schedule::command('blogs:delete-inactive')
    ->daily()
    ->at('02:00')
    ->timezone('Europe/Istanbul')
    ->withoutOverlapping()
    ->runInBackground();
