<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('tickets:close-stale')->everyMinute();
