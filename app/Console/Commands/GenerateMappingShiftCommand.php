<?php

namespace App\Console\Commands;

use App\Models\Cuti;
use Illuminate\Console\Command;
use App\Models\User;
use App\Models\MappingShift;
use Carbon\Carbon;
use App\Models\Shift;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class GenerateMappingShiftCommand extends Command
{
    /**
     *
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'absensi:generate-mapping-shift';

    /**
     *
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate dummy mapping shift data for a user within a date range.';

    /**
     *
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     *
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (app()->environment('production')) {
            if (!$this->confirm('PERINGATAN: Aplikasi berjalan di lingkungan produksi. Apakah Anda yakin ingin melanjutkan?')) {
                $this->info('Operasi dibatalkan.');
                return 0;
            }
        }

        // 1. Validasi User
        $userId = $this->ask('Masukkan User ID yang akan di-generate');
        $user = User::find($userId);

        if (!$user) {
            $this->error("User dengan ID '{$userId}' tidak ditemukan.");
            return 1;
        }

        // 2. Validasi Tanggal
        $startDateInput = $this->ask('Masukkan tanggal mulai (YYYY-MM-DD)');
        $endDateInput = $this->ask('Masukkan tanggal selesai (YYYY-MM-DD)');

        try {
            $startDate = Carbon::parse($startDateInput)->startOfDay();
            $endDate = Carbon::parse($endDateInput)->endOfDay();
        } catch (\Exception $e) {
            $this->error('Format tanggal tidak valid. Harap gunakan format YYYY-MM-DD.');
            return 1;
        }

        if ($startDate->isAfter($endDate)) {
            $this->error('Tanggal mulai tidak boleh lebih akhir dari tanggal selesai.');
            return 1;
        }

        // 3. Validasi Jumlah
        $jumlahIzin = (int)$this->ask('Jumlah Izin?', 0);
        $jumlahSakit = (int)$this->ask('Jumlah Sakit?', 0);
        $jumlahCuti = (int)$this->ask('Jumlah Cuti?', 0);

        $period = CarbonPeriod::create($startDate, $endDate);
        $totalDays = $period->count();
        $totalOffDays = $jumlahIzin + $jumlahSakit + $jumlahCuti;

        if ($totalOffDays > $totalDays) {
            $this->error("Jumlah total izin/sakit/lainnya ({$totalOffDays}) melebihi jumlah hari dalam rentang tanggal ({$totalDays}).");
            return 1;
        }

        $this->info("Memulai generate data untuk User: {$user->name} (ID: {$userId}) dari {$startDate->toDateString()} sampai {$endDate->toDateString()}");

        $allShifts = Shift::all();
        if ($allShifts->isEmpty()) {
            $this->error('Tidak ada data shift di database. Harap isi data master shift terlebih dahulu.');
            return 1;
        }

        $dates = $period->toArray();
        shuffle($dates);

        $this->getOutput()->progressStart($totalDays);

        DB::beginTransaction();
        try {
            // Alokasikan hari untuk Izin, Sakit, dan Lainnya
            $this->allocateDays($dates, $jumlahIzin, 'Izin Tidak Masuk', $user->id);
            $this->allocateDays($dates, $jumlahSakit, 'Izin Sakit', $user->id);
            $this->allocateDays($dates, $jumlahCuti, 'Cuti', $user->id);

            // Alokasikan sisa hari untuk shift kerja normal
            foreach ($dates as $date) {
                MappingShift::create([
                    'user_id' => $user->id,
                    'shift_id' => 1,
                    'tanggal' => $date,
                    'status_absen' => 'Masuk',
                ]);
                $this->getOutput()->progressAdvance();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->getOutput()->progressFinish();
            $this->error("Terjadi kesalahan saat menyimpan data: " . $e->getMessage());
            return 1;
        }

        $this->getOutput()->progressFinish();
        $this->info("\nBerhasil membuat {$totalDays} data mapping shift untuk user {$user->name}.");

        return 0;
    }

    /**
     *
     * Allocate specific non-working days.
     */
    private function allocateDays(array &$dates, int $count, string $keterangan, int $userId)
    {
        $allocatedDates = array_splice($dates, 0, $count);
        foreach ($allocatedDates as $date) {
            MappingShift::create([
                'user_id' => $userId,
                'shift_id' => null,
                'tanggal' => $date,
                'status_absen' => $keterangan,
            ]);
            Cuti::create([
                'user_id' => $userId,
                'nama_cuti' =>  $keterangan,
                'tanggal' => $date,
                'alasan_cuti' => $keterangan,
                'status_cuti' => 'Pending',
            ]);
            $this->getOutput()->progressAdvance();
        }
    }
}
