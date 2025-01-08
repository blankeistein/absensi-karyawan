<?php

namespace App\Console\Commands;

use App\Models\EventKalender;
use DOMDocument;
use DOMXPath;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use voku\helper\HtmlDomParser;

class EventCalenderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'eventkalender:update {year?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Libur Nasiondal Indonesia';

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
        $year = $this->argument("year");

        if (!$year) {
            $year = Carbon::now()->format("Y");
        }

        $html = HtmlDomParser::file_get_html("https://tanggalan.com/$year");
        $bulan = $html->findMulti("article ul");

        $eventKalender = [];

        foreach ($bulan as $key => $b) {
            $list = $b->findMulti("li");
            if (count($list) > 3) {
                $hari = $list[3]->findMulti("tr");
                foreach ($hari as $h) {
                    $parseDate = $h->findMulti("td");
                    $tanggal = $parseDate[0]->innertext;
                    $title = $parseDate[1]->innertext;

                    $split_tanggal = explode("-", $tanggal);
                    foreach ($split_tanggal as $tgl) {
                        $bln = $key + 1;
                        $tanggal = "$year-$bln-$tgl";

                        $cek = EventKalender::where("tanggal", $tanggal)->first();

                        if (!$cek) {
                            $eventKalender[] = [
                                "nama" => $title,
                                "tanggal" => "$year-$bln-$tgl"
                            ];
                        }
                    }
                }
            }
        }

        if (count($eventKalender) === 0) {
            echo "Event tahun $year belum ada atau kosong";
            return;
        }

        EventKalender::insert($eventKalender);
        echo "Event Tahun $year berhasil diperbarui";
        return 0;
    }
}
