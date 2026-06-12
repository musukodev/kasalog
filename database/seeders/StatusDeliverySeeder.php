<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StatusDelivery;

class StatusDeliverySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'nama_status_delivery' => 'Mulai dari pelabuhan',
                'deskripsi' => 'Mulai dari pelabuhan',
            ],
            [
                'nama_status_delivery' => 'Sedang berada pada pelabuhan',
                'deskripsi' => 'Sedang berada pada pelabuhan',
            ],
            [
                'nama_status_delivery' => 'Sudah sampai pada pelabuhan',
                'deskripsi' => 'Sudah sampai pada pelabuhan',
            ],
        ];

        foreach ($statuses as $status) {
            StatusDelivery::firstOrCreate(
                ['nama_status_delivery' => $status['nama_status_delivery']],
                $status
            );
        }
    }
}
