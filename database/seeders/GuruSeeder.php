<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $dataGuru = [
            [
                'nama' => 'Budi Santoso, S.Kom.',
                'nip' => '197501012005011001',
                'bidang' => 'Pemrograman Web',
            ],
            [
                'nama' => 'Siti Aminah, M.Pd.',
                'nip' => '198003122006042002',
                'bidang' => 'Pemrograman Gim',
            ],
            [
                'nama' => 'Drs. Ahmad Fauzi',
                'nip' => '196908171998021001',
                'bidang' => 'Basis Data',
            ],
        ];

        foreach ($dataGuru as $guru) {
            Guru::updateOrCreate(['nip' => $guru['nip']], $guru);
        }
    }
}