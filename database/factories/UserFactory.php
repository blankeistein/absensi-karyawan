<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'telepon' => $this->faker->phoneNumber(),
            'username' => $this->faker->userName(),
            'password' => bcrypt("123456"),
            'tgl_lahir' => $this->faker->date('Y-m-d', '2001-06-01'),
            'gender' => $this->faker->randomElement(['Laki-Laki', 'Perempuan']),
            'izin_sakit' => 0,
            'izin_cuti' => 0,
            'izin_lainnya' => 0,
            'izin_telat' => 0,
            'izin_pulang_cepat' => 0,
            'is_admin' => 'user',
            'jabatan_id' => '2',
            'lokasi_id' => '1',
            'gaji_pokok' => $this->faker->randomElement([1000000, 1500000]),
            'lembur' => 50000,
            'tunjangan' => 60000,
            'tunjangan_jabatan' => 70000,
            'bonus' => 20000,
            'sakit' => 0,
            'izin' => 10000,
            'terlambat' => 5000,
            'alpha' => 25000,
            'pinjaman' => 0,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
