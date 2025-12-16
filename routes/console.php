<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Event;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// -----------------------------------------------------------------------------
// Task Scheduling - Gestão de Estados de Eventos
// -----------------------------------------------------------------------------

Schedule::call(function () {
    $now = now();

    // 1. Iniciar Eventos:
    Event::where('start_date', '<=', $now)
         ->where('status', 'scheduled') 
         ->update(['status' => 'ongoing']);

    // 2. Terminar Eventos:
    Event::where('end_date', '<', $now)
         ->where('status', '!=', 'finished') 
         ->update(['status' => 'finished']);

})->everyMinute();