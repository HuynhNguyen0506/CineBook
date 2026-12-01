<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:send-showtime-reminders', function () {
    $this->info('Reminder command placeholder: configure scheduled notifications after mail/database queue setup.');
})->purpose('Send reminders two hours before showtime');
