<?php

namespace App\Exports;

use App\Models\MappingShift;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Stringable;

class AbsensiExport implements FromCollection, WithStyles
{
    public function styles(Worksheet $sheet)
    {
        $highestColumn = $sheet->getHighestColumn();
        $highestRow = $sheet->getHighestRow();

        //BORDER
        $sheet->getStyle("A2:$highestColumn" . $highestRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // HEADER
        // $sheet->getStyle("A1:" . $highestColumn . "1")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // WRAP TEXT
        $sheet->getStyle("A2:$highestColumn" . $highestRow)->getAlignment()->setWrapText(true);

        // ALIGNMENT TEXT
        $sheet->getStyle("A2:$highestColumn" . $highestRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
        $sheet->getStyle("A2:$highestColumn" . "2")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');

        $sheet->getStyle("B2:$highestColumn" . $highestRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->getColumnDimension('A')->setWidth(24);

        //BOLD FIRST ROW
        return [
            // Style the first row as bold text.
            1    => ['font' => ['bold' => true, 'size' => 16]],
            2    => ['font' => ['bold' => true]],
        ];
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $mulai = request()->input('mulai');
        $akhir = request()->input('akhir');

        $start = Carbon::create($mulai);
        $end = Carbon::create($akhir);
        $data = [];
        $data[] = ['Data Absensi', '', '', ''];

        $periode = CarbonPeriod::create($start, $end);

        $header = [];
        $header[] = 'Nama';
        foreach ($periode as $date) {
            $header[] = $date->format('d/m');
        }
        $data[] = $header;

        $users = User::where('is_admin', '!=', 'admin')->orderBy('name', 'ASC')->get();
        foreach ($users as $user) {
            $absen = MappingShift::where('user_id', $user->id)->whereBetween('tanggal', [$mulai, $akhir])->get();
            $jam_absen = $absen->map(function ($item) {
                if (!$item->jam_absen && !$item->jam_pulang) {
                    return "";
                }

                return $item->jam_absen . ' - ' . $item->jam_pulang;
            });
            $name = ucwords(strtolower($user->name));

            $data[] = (new Collection([$name]))->merge($jam_absen);
        }

        return new Collection($data);
    }
}
