<?php

namespace Database\Seeders;

use App\Models\MappingShift;
use App\Models\User;
use Illuminate\Database\Seeder;

class MappingShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = User::all();

        for ($i = 1; $i < 31; $i++) {
            foreach ($users as $user) {
                MappingShift::create([
                    'user_id' => $user->id,
                    'shift_id' => 2,
                    'tanggal' => '2024-09-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'jam_absen' => '07:58',
                    'telat' => 0,
                    'lat_absen' => '-6.3707314',
                    'long_absen' => '106.8138057',
                    'jarak_masuk' => 0,
                    'foto_jam_absen' => 'foto_jam_absen/61LJSfwFdUQNnfDEGlBRQ7ZJU57Tgt4977Ec7E6D.png',
                    'jam_pulang' => '12:50',
                    'lat_pulang' => '-6.3707314',
                    'long_pulang' => '106.8138057',
                    'jarak_pulang' => 0,
                    'pulang_cepat' => 15000,
                    'foto_jam_pulang' => 'foto_jam_absen/61LJSfwFdUQNnfDEGlBRQ7ZJU57Tgt4977Ec7E6D.png',
                    'status_absen' => 'Masuk',
                    'lock_location' => 1,
                ]);
            }
        }
    }
}
