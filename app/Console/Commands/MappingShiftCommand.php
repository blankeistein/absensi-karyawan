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
    protected $signature = 'mappingshift:insert';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Masukin mapping shift user id satu bulan kedepan';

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
        $users = User::where('is_admin', 'user')->get();
        $date = Carbon::now()->addMonth();

        $start = $date->copy()->startOfMonth();
        $end = $date->copy()->endOfMonth();

        while ($start->lte($end)) {
            $tanggal = $start->format("Y-m-d");
            if (EventKalender::where("tanggal", $tanggal)->count() > 0 || $start->isSunday() || $start->isSaturday()) {
                $shift_id = 8;
                $shift = Shift::where("nama_shift", "Weekend")->first();
                if ($shift->count() > 0) {
                    $shift_id = $shift->id;
                }
            } else {
                $shift_id = 7;
                $shift = Shift::where("nama_shift", "Weekdays")->first();
                if ($shift->count() > 0) {
                    $shift_id = $shift->id;
                }
            }

            $mapingShifts = [];

            foreach ($users as $user) {
                $cek = MappingShift::where('user_id', $user->id)->where('tanggal', $tanggal)->first();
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
                ];

                $mapingShifts[] = $mapShift;
            }

            MappingShift::insert($mapingShifts);

            echo count($mapingShifts) . " total inserted at " . $start->toDateString() . " \n";

            $start->addDay();
        }
    }
}
