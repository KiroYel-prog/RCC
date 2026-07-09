<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('events:send-reminders')->everyMinute();
Schedule::command('events:send-new-event-emails')->everyMinute();
