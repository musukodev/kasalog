<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$histories = \App\Models\TrackingHistory::all();
foreach($histories as $h) {
    if(strpos($h->catatan, 'Tanjung Balai Karimun') !== false && $h->kode_status_delivery == 2) {
        $h->kode_status_delivery = 3;
        $h->save();
        $do = \App\Models\DetailOrder::find($h->kode_detail_order);
        if($do) { 
            $do->kode_status_delivery = 3; 
            $do->save(); 
        }
    }
}
echo 'Fixed history';
