<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Jabatan::create([
            'nama_jabatan' => 'Admin',
            'manager' => '1'
        ]);

        Jabatan::create([
            'nama_jabatan' => 'Karyawan'
        ]);
    }
}
