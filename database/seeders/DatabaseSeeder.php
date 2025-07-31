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
use Illuminate\Cache\DatabaseStore;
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
        $this->call([
            UserSeeder::class,
            CounterSeeder::class,
            EventKalenderSeeder::class,
            GolonganSeeder::class,
            JabatanSeeder::class,
            LokasiSeeder::class,
            MappingShiftSeeder::class,
            ShiftSeeder::class,
            StatusPtkpSeeder::class,
            TunjanganSeeder::class,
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
    }
}
