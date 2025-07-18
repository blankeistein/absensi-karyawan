<?php

namespace Database\Seeders;

use App\Models\Counter;
use App\Models\Golongan;
use App\Models\Jabatan;
use App\Models\Lokasi;
use App\Models\MappingShift;
use App\Models\Payroll;
use App\Models\ResetCuti;
use App\Models\User;
use App\Models\Shift;
use App\Models\StatusPtkp;
use App\Models\Tunjangan;
use Database\Factories\UserFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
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

        Jabatan::create([
            'nama_jabatan' => 'Admin',
            'manager' => '1'
        ]);

        Jabatan::create([
            'nama_jabatan' => 'Karyawan'
        ]);


        Golongan::create([
            'name' => 'DIREKSI'
        ]);

        Golongan::create([
            'name' => 'KABAG'
        ]);

        Golongan::create([
            'name' => 'KARYAWAN'
        ]);

        Golongan::create([
            'name' => 'PELAKSANA'
        ]);


        Shift::create([
            'nama_shift' => "Libur",
            'jam_masuk' => "00:00",
            'jam_keluar' => "00:00",
        ]);

        Shift::create([
            'nama_shift' => "Office",
            'jam_masuk' => "08:00",
            'jam_keluar' => "17:00",
        ]);

        Shift::create([
            'nama_shift' => "Siang",
            'jam_masuk' => "13:00",
            'jam_keluar' => "21:00",
        ]);

        Shift::create([
            'nama_shift' => "Malam",
            'jam_masuk' => "21:00",
            'jam_keluar' => "07:00",
        ]);

        Lokasi::create([
            'nama_lokasi' => 'Wilayah Pusat',
            'lat_kantor' => '-6.3707314',
            'long_kantor' => '106.8138057',
            'radius' => '200',
            'status' => 'approved',
            'created_by' => 1
        ]);

        ResetCuti::create([
            'izin_cuti' => '10',
            'izin_dinas_luar' => '10',
            'izin_sakit' => '10',
            'izin_cek_kesehatan' => '10',
            'izin_keperluan_pribadi' => '10',
            'izin_lainnya' => '10',
            'izin_telat' => '10',
            'izin_pulang_cepat' => '10',
        ]);

        Tunjangan::create([
            'golongan_id' => 1,
            'tunjangan_makan' => '20000.00',
            'tunjangan_transport' => '20000.00'
        ]);

        Tunjangan::create([
            'golongan_id' => 2,
            'tunjangan_makan' => '30000.00',
            'tunjangan_transport' => '20000.00'
        ]);

        // Attach shift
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

        Tunjangan::create([
            'golongan_id' => 3,
            'tunjangan_makan' => '30000.00',
            'tunjangan_transport' => '30000.00'
        ]);

        StatusPtkp::create([
            'name' => 'TK/0',
            'ptkp_2016' => '54000000',
            'ptkp_2015' => '36000000',
            'ptkp_2009_2012' => '15840000',
        ]);
        StatusPtkp::create([
            'name' => 'TK/1',
            'ptkp_2016' => '58500000',
            'ptkp_2015' => '39000000',
            'ptkp_2009_2012' => '17160000',
        ]);

        StatusPtkp::create([
            'name' => 'TK/2',
            'ptkp_2016' => '63000000',
            'ptkp_2015' => '42000000',
            'ptkp_2009_2012' => '18480000',
        ]);
        StatusPtkp::create([
            'name' => 'TK/3',
            'ptkp_2016' => '67500000',
            'ptkp_2015' => '45000000',
            'ptkp_2009_2012' => '19800000',
        ]);

        Counter::create([
            'name' => 'Gaji',
            'text' => 'GJ',
            'counter' => 0
        ]);
    }
}
