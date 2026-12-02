<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('rental:expire-pending', function () {
    $expired = \App\Models\Pemesanan::where('status', 'Menunggu Pembayaran')
        ->where('created_at', '<=', now()->subMinutes(15))
        ->update([
            'status' => 'Dibatalkan',
            'id_sopir' => null,
        ]);

    $this->info("{$expired} pesanan kedaluwarsa dibatalkan.");
})->purpose('Batalkan pesanan yang melewati batas pembayaran 15 menit');
