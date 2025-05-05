<?php

namespace App\Console\Commands;

use App\Models\MappingShift;
use Carbon\Carbon as CarbonCarbon;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class MappingShiftViewCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mappingshift:view {startDate?} {endDate?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Melihat shift bulan tertentu';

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
        $startOfMonth = $this->argument('startDate') ? Carbon::parse($this->argument('startDate')) : now()->subMonth();
        $endOfMonth = $this->argument('endDate') ? Carbon::parse($this->argument('endDate')) : now();

        $this->info('Menampilkan data shift dari ' . $startOfMonth->format('Y-m-d') . ' hingga ' . $endOfMonth->format('Y-m-d'));

        $currentDate = $startOfMonth->copy();
        while ($currentDate->lte($endOfMonth)) {
            $shifts = MappingShift::whereDate('tanggal', $currentDate)->get();
            if ($shifts->isNotEmpty()) {
                $this->info('Tanggal: ' . $currentDate->format('Y-m-d') . ' - Jumlah data: ' . $shifts->count());
            } else {
                $this->info('Tidak ada data untuk tanggal: ' . $currentDate->format('Y-m-d'));
            }
            $currentDate->addDay();
        }
    }
}
