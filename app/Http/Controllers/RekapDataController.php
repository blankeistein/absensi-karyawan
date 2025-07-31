<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\User;
use App\Models\Lembur;
use App\Models\Counter;
use App\Models\MappingShift;
use App\Models\Payroll;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class RekapDataController extends Controller
{
    public function index()
    {
        return view('rekapdata.index', [
            'title' => 'Rekap Data Absensi',
        ]);
    }

    public function getData()
    {
        request()->validate([
            'mulai' => 'required',
            'akhir' => 'required',
        ]);

        date_default_timezone_set('Asia/Jakarta');

        $user = User::orderBy('name', 'ASC')->where('is_admin', '!=', 'admin')->paginate(100)->withQueryString();

        $mulai = request()->input('mulai');
        $akhir = request()->input('akhir');
        $title = "Rekap Data Absensi";

        return view('rekapdata.getdata', [
            'title' => $title,
            'data_user' => $user,
            'tanggal_mulai' => $mulai,
            'tanggal_akhir' => $akhir
        ]);
    }

    public function payroll($id)
    {
        $user = User::find($id);
        $mulai = request()->input('mulai');
        $akhir = request()->input('akhir');
        $counter = Counter::where('name', 'Gaji')->first();
        $counter->update(['counter' => $counter->counter + 1]);
        $next_number = str_pad($counter->counter, 6, '0', STR_PAD_LEFT);
        $no_gaji = $counter->text . $next_number;

        // $jumlah_sakit = $user;
        // dd($jumlah_sakit);

        return view('rekapdata.payroll2', [
            'title' => 'Penggajian',
            'user' => $user,
            'tanggal_mulai' => $mulai,
            'tanggal_akhir' => $akhir,
            'no_gaji' => $no_gaji
        ]);
    }

    public function tambahPayroll(Request $request)
    {
        $cek = Payroll::where('user_id', $request['user_id'])->where('bulan', $request['bulan'])->where('tahun', $request['tahun'])->first();
        if ($cek) {
            Alert::error('Failed', 'Sudah Ada Data Pada Bulan Dan Tahun Tersebut!');
            return redirect('/rekap-data/get-data?mulai=' . $request['mulai'] . '&akhir=' . $request['akhir'])->with('failed', 'Data Berhasil Disimpan');
        } else {
            $validated = $request->validate([
                'user_id' => 'required',
                'bulan' => 'required',
                'tahun' => 'required',
                'persentase_kehadiran' => 'required',
                'no_gaji' => 'required',
                'gaji_pokok' => 'required',
                'uang_transport' => 'required',
                'jumlah_alpha' => 'required',
                'uang_alpha' => 'required',
                'total_alpha' => 'required',
                'jumlah_lembur' => 'required',
                'uang_lembur' => 'required',
                'total_lembur' => 'required',
                'jumlah_sakit' => 'required',
                'uang_sakit' => 'required',
                'total_sakit' => 'required',
                'jumlah_izin' => 'required',
                'uang_izin' => 'required',
                'total_izin' => 'required',
                'uang_bonus' => 'required',
                'jumlah_bonus' => 'required',
                'total_bonus' => 'required',
                'uang_tunjangan_jabatan' => 'required',
                'jumlah_terlambat' => 'required',
                'uang_terlambat' => 'required',
                'total_terlambat' => 'required',
                'jumlah_kehadiran' => 'required',
                'uang_kehadiran' => 'required',
                'total_kehadiran' => 'required',
                'pinjaman' => 'required',
                'bayar_pinjaman' => 'required',
                'total_penjumlahan' => 'required',
                'total_pengurangan' => 'required',
                'grand_total' => 'required',
            ]);

            if ($request['uang_tambahan'] > 0) {
                $validated['uang_tambahan'] = str_replace(',', '', $request['uang_tambahan']);
                $validated['keterangan_uang_tambahan'] = $request['keterangan_uang_tambahan'];
            }

            if ($request['potongan_tambahan'] > 0) {
                $validated['potongan_tambahan'] = str_replace(',', '', $request['potongan_tambahan']);
                $validated['keterangan_potongan_tambahan'] = $request['keterangan_potongan_tambahan'];
            }

            $validated['gaji_pokok'] = str_replace(',', '', $validated['gaji_pokok']);
            $validated['uang_transport'] = str_replace(',', '', $validated['uang_transport']);
            $validated['uang_tunjangan_jabatan'] = str_replace(',', '', $validated['uang_tunjangan_jabatan']);
            $validated['uang_alpha'] = str_replace(',', '', $validated['uang_alpha']);
            $validated['total_alpha'] = str_replace(',', '', $validated['total_alpha']);
            $validated['uang_lembur'] = str_replace(',', '', $validated['uang_lembur']);
            $validated['total_lembur'] = str_replace(',', '', $validated['total_lembur']);
            $validated['uang_sakit'] = str_replace(',', '', $validated['uang_sakit']);
            $validated['total_sakit'] = str_replace(',', '', $validated['total_sakit']);
            $validated['uang_izin'] = str_replace(',', '', $validated['uang_izin']);
            $validated['total_izin'] = str_replace(',', '', $validated['total_izin']);
            $validated['uang_bonus'] = str_replace(',', '', $validated['uang_bonus']);
            $validated['total_bonus'] = str_replace(',', '', $validated['total_bonus']);
            $validated['uang_terlambat'] = str_replace(',', '', $validated['uang_terlambat']);
            $validated['total_terlambat'] = str_replace(',', '', $validated['total_terlambat']);
            $validated['uang_kehadiran'] = str_replace(',', '', $validated['uang_kehadiran']);
            $validated['total_kehadiran'] = str_replace(',', '', $validated['total_kehadiran']);
            $validated['pinjaman'] = str_replace(',', '', $validated['pinjaman']);
            $validated['bayar_pinjaman'] = str_replace(',', '', $validated['bayar_pinjaman']);
            $validated['total_penjumlahan'] = str_replace(',', '', $validated['total_penjumlahan']);
            $validated['total_pengurangan'] = str_replace(',', '', $validated['total_pengurangan']);
            $validated['grand_total'] = str_replace(',', '', $validated['grand_total']);

            $user = User::find($request['user_id']);
            $user->update(['pinjaman' => $user->pinjaman - $validated['bayar_pinjaman']]);

            Payroll::create($validated);
            return redirect('/rekap-data/get-data?mulai=' . $request['mulai'] . '&akhir=' . $request['akhir'])->with('success', 'Data Berhasil Disimpan');
        }
    }
}
