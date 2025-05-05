<?php

namespace App\Console\Commands;

use App\Models\EventKalender;
use App\Models\MappingShift;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class MappingShiftCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mappingshift:insert {startDate?} {endDate?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Masukin mapping shift user id satu bulan kedepan atau dengan paramter startDate(2025-01-01) dan endDate(2025-01-31)';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('===============================================');
        $this->info('Menjalankan perintah untuk memasukkan mapping shift...');
        $startDate = $this->argument('startDate') ? Carbon::parse($this->argument('startDate')) : now()->addMonth()->startOfMonth();
        $endDate = $this->argument('endDate') ? Carbon::parse($this->argument('endDate')) : now()->addMonth()->endOfMonth();
        $this->info('Tanggal mulai: ' . $startDate->format('Y-m-d'));
        $this->info('Tanggal akhir: ' . $endDate->format('Y-m-d'));

        $users = User::where('is_admin', 'user')->get();
        $this->info('Jumlah pekerja: ' . $users->count());

        $start = $startDate->copy();
        $this->info('');

        while ($start->lte($endDate)) {
            $tanggal = $start->format("Y-m-d");
            if (EventKalender::whereDate('tanggal', $start)->exists()) {
                $shift_id = 9;
                // $shift = Shift::where("nama_shift", "Weekend")->first();
                // if ($shift->count() > 0) {
                //     $shift_id = $shift->id;
                // }
            } elseif ($start->isSunday() || $start->isSaturday()) {
                $shift_id = 8;
                // $shift = Shift::where("nama_shift", "Weekend")->first();
                // if ($shift->count() > 0) {
                //     $shift_id = $shift->id;
                // }
            } else {
                $shift_id = 7;
                // $shift = Shift::where("nama_shift", "Weekdays")->first();
                // if ($shift->count() > 0) {
                //     $shift_id = $shift->id;
                // }
            }

            $mapingShifts = [];

            foreach ($users as $user) {
                $cek = MappingShift::where('user_id', $user->id)->whereDate('tanggal', $tanggal)->exists();
                if ($cek) {
                    continue;
                }

                $mapShift = [
                    "status_absen" => "Tidak Masuk",
                    "tanggal" => $tanggal,
                    "user_id" => $user->id,
                    "shift_id" => $shift_id,
                    "lock_location" => 1,
                    "telat" => 0,
                    "pulang_cepat" => 0,
                    "created_at" => now(),
                    "updated_at" => now(),
                ];

                $mapingShifts[] = $mapShift;
            }

            MappingShift::insert($mapingShifts);

            // echo count($mapingShifts) . " total inserted at " . $start->toDateString() . " \n";
            $this->info('Tanggal: ' . $start->format('Y-m-d') . ' - Jumlah data: ' . MappingShift::whereDate('tanggal', $start)->count());

            $start->addDay();
        }
        $this->info('===============================================');
    }
}
