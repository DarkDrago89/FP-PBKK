<?php

use App\Services\PaymentService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schedule;

// Batalkan transaksi yang lewat 15 menit tanpa dibayar (FR-16).
// Jalankan `php artisan schedule:work` saat demo, atau panggil manual perintah di bawah.
Artisan::command('transaksi:kedaluwarsa', function (PaymentService $payments) {
    $this->info($payments->expireOverdue().' transaksi dibatalkan karena kedaluwarsa.');
})->purpose('Batalkan transaksi yang belum dibayar lebih dari 15 menit');

// Salin foto demo ke storage publik tanpa mengubah database
// (dipakai setelah mengimpor 02_DATABASE/database.sql, bukan `migrate --seed`).
Artisan::command('demo:foto', function () {
    $files = File::glob(database_path('seeders/images/*.jpg'));
    foreach ($files as $file) {
        Storage::disk('public')->put('demo/'.basename($file), File::get($file));
    }
    $this->info(count($files).' foto demo disalin ke storage/app/public/demo.');
})->purpose('Salin foto data demo ke storage publik');

Schedule::command('transaksi:kedaluwarsa')->everyMinute();
