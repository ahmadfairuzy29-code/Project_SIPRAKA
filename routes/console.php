<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('sipraka:send-reminder --type=masuk')->weekdays()->at('07:45');
Schedule::command('sipraka:send-reminder --type=pulang')->weekdays()->at('17:00');