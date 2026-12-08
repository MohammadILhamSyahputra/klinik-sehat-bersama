<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dokters = [
            [
                'email' => 'dokter.umum1@klinik.com',
                'name' => 'Hendra Wijaya',
                'no_telp' => '081311110001',
                'spesialisasi' => 'Dokter Umum',
                'jadwal' => [
                    'Senin' => ['08:00', '14:00'],
                    'Selasa' => ['08:00', '14:00'],
                    'Rabu' => ['08:00', '14:00'],
                    'Kamis' => ['08:00', '14:00'],
                    'Jumat' => ['08:00', '12:00'],
                    'Sabtu' => ['09:00', '13:00'],
                ],
            ],
            [
                'email' => 'dokter.gigi@klinik.com',
                'name' => 'drg.Maya Kusuma',
                'no_telp' => '081311110002',
                'spesialisasi' => 'Dokter Gigi',
                'jadwal' => [
                    'Senin' => ['09:00', '15:00'],
                    'Rabu' => ['09:00', '15:00'],
                    'Jumat' => ['09:00', '15:00'],
                    'Sabtu' => ['09:00', '13:00'],
                ],
            ],
            [
                'email' => 'dokter.kandungan@klinik.com',
                'name' => 'Ratna Sari, Sp.OG',
                'no_telp' => '081311110003',
                'spesialisasi' => 'Kebidanan & Kandungan',
                'jadwal' => [
                    'Selasa' => ['10:00', '16:00'],
                    'Kamis' => ['10:00', '16:00'],
                    'Sabtu' => ['08:00', '12:00'],
                ],
            ],
            [
                'email' => 'dokter.tht@klinik.com',
                'name' => 'Fajar Nugroho, Sp.THT-KL',
                'no_telp' => '081311110004',
                'spesialisasi' => 'Telinga Hidung Tenggorokan (THT)',
                'jadwal' => [
                    'Senin' => ['13:00', '18:00'],
                    'Rabu' => ['13:00', '18:00'],
                    'Jumat' => ['13:00', '17:00'],
                ],
            ],
            [
                'email' => 'dokter.kulit@klinik.com',
                'name' => 'Nadia Putri, Sp.DV',
                'no_telp' => '081311110005',
                'spesialisasi' => 'Kulit & Kelamin',
                'jadwal' => [
                    'Selasa' => ['09:00', '14:00'],
                    'Kamis' => ['09:00', '14:00'],
                    'Sabtu' => ['10:00', '14:00'],
                ],
            ],
            [
                'email' => 'dokter.jantung@klinik.com',
                'name' => 'Agus Salim, Sp.JP',
                'no_telp' => '081311110006',
                'spesialisasi' => 'Jantung & Pembuluh Darah',
                'jadwal' => [
                    'Senin' => ['08:00', '12:00'],
                    'Rabu' => ['08:00', '12:00'],
                    'Jumat' => ['08:00', '12:00'],
                ],
            ],
            [
                'email' => 'dokter.saraf@klinik.com',
                'name' => 'Dian Permata, Sp.N',
                'no_telp' => '081311110007',
                'spesialisasi' => 'Saraf (Neurologi)',
                'jadwal' => [
                    'Selasa' => ['14:00', '19:00'],
                    'Kamis' => ['14:00', '19:00'],
                    'Sabtu' => ['09:00', '13:00'],
                ],
            ],
            [
                'email' => 'dokter.paru@klinik.com',
                'name' => 'Bambang Susilo, Sp.P',
                'no_telp' => '081311110008',
                'spesialisasi' => 'Paru & Pernapasan',
                'jadwal' => [
                    'Senin' => ['15:00', '20:00'],
                    'Rabu' => ['15:00', '20:00'],
                    'Jumat' => ['15:00', '19:00'],
                ],
            ],
            [
                'email' => 'dokter.ortopedi@klinik.com',
                'name' => 'Reza Mahendra, Sp.OT',
                'no_telp' => '081311110009',
                'spesialisasi' => 'Ortopedi & Tulang',
                'jadwal' => [
                    'Selasa' => ['08:00', '13:00'],
                    'Kamis' => ['08:00', '13:00'],
                    'Minggu' => ['09:00', '12:00'],
                ],
            ],
            [
                'email' => 'dokter.jiwa@klinik.com',
                'name' => 'Sinta Dewi, Sp.KJ',
                'no_telp' => '081311110010',
                'spesialisasi' => 'Kedokteran Jiwa (Psikiatri)',
                'jadwal' => [
                    'Senin' => ['10:00', '15:00'],
                    'Kamis' => ['10:00', '15:00'],
                    'Sabtu' => ['10:00', '14:00'],
                ],
            ],
        ];

        foreach ($dokters as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'peran' => User::PERAN_DOKTER,
                    'no_telp' => $data['no_telp'],
                ]
            );

            $dokter = Dokter::updateOrCreate(
                ['user_id' => $user->id],
                ['spesialisasi' => $data['spesialisasi']]
            );

            foreach ($data['jadwal'] as $hari => [$mulai, $selesai]) {
                JadwalPraktik::updateOrCreate(
                    ['dokter_id' => $dokter->id, 'hari' => $hari],
                    ['jam_mulai' => $mulai, 'jam_selesai' => $selesai]
                );
            }
        }
    }
}

