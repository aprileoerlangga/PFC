<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JenisEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                'nama_lomba' => 'Sabtu Pagi',
                'status' => 1,
            ],
            [
                'nama_lomba' => 'Sabtu Siang',
                'status' => 1,
            ],
            [
                'nama_lomba' => 'Event (hari libur nasional, peringatan/perayaan hari tertentu)',
                'status' => 1,
            ]
        ];
        foreach ($datas as $data) {
            \App\Models\JenisEvent::create($data);
        }
        echo "Jenis Event seeded successfully.\n";
    }
}
