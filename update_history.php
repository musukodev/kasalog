<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$histories = \App\Models\TrackingHistory::all();
foreach($histories as $h) {
    if(strpos($h->catatan, 'Status awal') !== false && strpos($h->catatan, '[Lokasi') === false) {
        $do = \App\Models\DetailOrder::with('order')->find($h->kode_detail_order);
        if($do && $do->order) {
            $pelabuhanAwal = \App\Models\Pelabuhan::where('kode_pelabuhan', $do->order->pengiriman_awal)->first();
            $namaPelabuhanAwal = $pelabuhanAwal ? $pelabuhanAwal->nama_pelabuhan : $do->order->pengiriman_awal;
            $h->catatan = '[Lokasi: ' . $namaPelabuhanAwal . '] - ' . $h->catatan;
            $h->save();
        }
    }
}
echo 'Updated old records';
