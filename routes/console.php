<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Product;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto-reject expired DRAFT products every minute
Schedule::call(function () {
    Product::where('status', 'DRAFT')
        ->where('end_time', '<=', now())
        ->update(['status' => 'CANCELLED']);
})->everyMinute();
