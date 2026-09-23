<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

/*
|--------------------------------------------------------------------------
| Scheduled work
|--------------------------------------------------------------------------
|
| Overdue invoices are chased once a day. The invoice scope itself enforces
| the minimum gap between reminders, so nothing is emailed twice in a row.
|
*/

Schedule::command('invoices:remind-overdue')
    ->dailyAt('09:00')
    ->withoutOverlapping()
    ->onOneServer();
