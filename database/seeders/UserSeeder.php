<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'telepon' => '081234567890',
            'username' => 'admin',
            'password' => bcrypt('123456'),
            'tgl_lahir' => date('Y-m-d'),
            'gender' => 'Laki-Laki',
            'tgl_join' => '1998-01-26',
            'status_nikah' => 'Menikah',
            'alamat' => 'Jl Patimmura',
            'izin_sakit' => '0',
            'izin_cuti' => '0',
            'izin_lainnya' => '0',
            'izin_telat' => '0',
            'izin_pulang_cepat' => '0',
            'is_admin' => 'admin',
            'jabatan_id' => '1',
            'lokasi_id' => '1',
            'rekening' => '7910123123',
            'gaji_pokok' => 0,
            'makan_transport' => 0,
            'lembur' => 0,
            'tunjangan' => 0,
            'tunjangan_jabatan' => 0,
            'bonus' => 0,
            'sakit' => 0,
            'izin' => 0,
            'terlambat' => 0,
            'alpha' => 0,
            'pinjaman' => 0,
        ]);

        User::factory(10)->create();
    }
}
