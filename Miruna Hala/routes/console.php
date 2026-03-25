<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule::command('inspire')->hourly();
Schedule::command('subscriptions:cancel-expired')->hourly();
Schedule::command('accounts:process-deletions')->daily();
Schedule::command('activity:clean')->daily();

// Flip overdue invoices daily at 08:00
Schedule::call(function () {
    \App\Models\Invoice::whereIn('status', ['issued', 'sent'])
        ->whereNotNull('due_date')
        ->where('due_date', '<', now()->startOfDay())
        ->update(['status' => 'overdue']);
})->dailyAt('08:00')->name('invoices:mark-overdue');
