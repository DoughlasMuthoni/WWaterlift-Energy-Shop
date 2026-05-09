<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('feed:generate')->dailyAt('03:00');
Schedule::command('queue:work --stop-when-empty')->everyMinute()->withoutOverlapping();
