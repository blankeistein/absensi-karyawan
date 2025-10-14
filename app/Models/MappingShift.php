<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MappingShift extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function Lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'location_id');
    }

    public static function dataAbsen()
    {
        date_default_timezone_set('Asia/Jakarta');
        $tglskrg = date('Y-m-d');

        $user_id = request()->input('user_id');
        $mulai = request()->input('mulai');
        $akhir = request()->input('akhir');

        if ($mulai && $akhir) {
            $data_absen = MappingShift::select('mapping_shifts.*', 'users.name', DB::raw("CASE WHEN lemburs.user_id IS NOT NULL AND lemburs.tanggal = mapping_shifts.tanggal THEN 'Lembur' ELSE '' END AS lemburs"))
                ->rightJoin('users', function ($join) use ($mulai, $akhir) {
                    $join->on('users.id', '=', 'mapping_shifts.user_id')
                        ->whereBetween('tanggal', [$mulai, $akhir]);
                })
                ->leftJoin('lemburs', function ($join) use ($mulai, $akhir) {
                    $join->on('lemburs.user_id', '=', 'mapping_shifts.user_id')
                        ->whereBetween('lemburs.tanggal', [$mulai, $akhir]);
                })
                ->when($user_id, function ($query) use ($user_id) {
                    return $query->where('users.id', $user_id);
                })
                ->where('mapping_shifts.tanggal', '!=', NULL)
                ->where('users.is_admin', '!=', 'admin')
                ->orderBy('mapping_shifts.tanggal', 'ASC')
                ->orderBy('users.name', 'ASC');
        } else {
            $data_absen = MappingShift::select('mapping_shifts.*', 'users.name', DB::raw("CASE WHEN lemburs.user_id IS NOT NULL THEN 'Lembur' ELSE '' END AS lemburs"))
                ->rightJoin('users', function ($join) use ($tglskrg) {
                    $join->on('users.id', '=', 'mapping_shifts.user_id')
                        ->where('mapping_shifts.tanggal', '=', $tglskrg);
                })
                ->leftJoin('lemburs', function ($join) use ($tglskrg) {
                    $join->on('lemburs.user_id', '=', 'mapping_shifts.user_id')
                        ->where('lemburs.tanggal', '=', $tglskrg);
                })
                ->when(auth()->user()->is_admin == 'user', function ($query) {
                    return $query->where('users.id', auth()->user()->id);
                })
                ->when($user_id, function ($query) use ($user_id) {
                    return $query->where('users.id', $user_id);
                })
                ->where('users.is_admin', '!=', 'admin')
                ->orderBy('users.name', 'ASC')
                ->orderBy('mapping_shifts.tanggal', 'ASC');
        }

        return $data_absen;
    }
}
