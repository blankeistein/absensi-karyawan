<?php

namespace App\Imports;

use App\Models\Jabatan;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $jabatan = Jabatan::where('nama_jabatan', $row['jabatan'])->first();
        if ($jabatan) {
            $jabatan_id = $jabatan->id;
        } else {
            $jabatan_new = Jabatan::create([
                'nama_jabatan' => $row['jabatan']
            ]);
            $jabatan_id = $jabatan_new->id;
        }

        $lokasi = Lokasi::where('nama_lokasi', $row['lokasi'])->first();
        if ($lokasi) {
            $lokasi_id = $lokasi->id;
        } else {
            $lokasi_new = Lokasi::create([
                'nama_lokasi' => $row['lokasi'],
                'created_by' => auth()->user()->id,
                'status' => 'approved',
            ]);

            $lokasi_id = $lokasi_new->id;
        }
        return new User([
            "name" => $row["nama"],
            "email" => $row["email"],
            "telepon" => $row["telepon"],
            "username" => $row["username"],
            "password" => Hash::make($row['password']),
            "gender" => $row["gender"],
            "alamat" => $row['alamat'],
            "izin_cuti" => $row["cuti"],
            "izin_sakit" => $row["izin_sakit"],
            "izin_lainnya" => $row["izin_lainnya"],
            "izin_telat" => $row['izin_terlambat'],
            "izin_pulang_cepat" => $row['izin_pulang_cepat'],
            "is_admin" => 'user',
            "jabatan_id" => $jabatan_id,
            "lokasi_id" => $lokasi_id,
            "rekening" => $row['rekening'],
            "gaji_pokok" => $row['gaji_pokok'],
            "makan_transport" => $row['uang_makan'],
            "lembur" => $row['lembur'],
            "tunjangan" => $row['tunjangan'],
            "tunjangan_jabatan" => $row['tunjangan_jabatan'],
            "bonus" => $row['bonus'],
            "sakit" => $row['denda_sakit'],
            "izin" => $row['denda_izin'],
            "terlambat" => $row['denda_terlambat'],
            "alpha" => $row['denda_alpha'],
            "pinjaman" => $row['pinjaman'],
        ]);
    }
}
