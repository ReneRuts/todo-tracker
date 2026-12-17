<?php

use Illuminate\Support\Facades\Schedule;

// Reminders are checked every 30 minutes during the day. Each reminder is sent only once,
// so a laptop that was switched off earlier still catches up at the next run.
Schedule::command('tasks:send-reminders')
    ->everyThirtyMinutes()
    ->between('08:00', '21:00')
    ->timezone('Europe/Brussels');

// Weekly overview: Sunday 17:00. The week it covers runs Monday 00:00 to Sunday 23:59.
Schedule::command('tasks:send-weekly-overview')
    ->weeklyOn(0, '17:00')
    ->timezone('Europe/Brussels');
