<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RekapDataExport implements FromCollection, WithHeadings, WithColumnWidths, WithEvents
{
    private $rows;

    function __construct($rows)
    {
        $this->rows = $rows;
    }
    public function collection()
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Pegawai',
            'Cuti',
            // 'Izin Tidak Masuk',
            'Izin Sakit',
            'Hadir',
            'Alfa',
            'Libur',
            'Terlambat',
            'Pulang Cepat',
            'Lembur',
            'Presentase Kehadiran',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 24,
            'C' => 10,
            // 'D' => 18,
            'D' => 12,
            'E' => 10,
            'F' => 8,
            'G' => 10,
            'H' => 12,
            'I' => 14,
            'J' => 10,
            'K' => 20,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestCol = 'K';
                $fullRange  = "A1:{$highestCol}{$highestRow}";
                $headerRange = "A1:{$highestCol}1";
                $dataRange = "A2:{$highestCol}{$highestRow}";

                // Freeze top row
                $sheet->freezePane('A2');

                // Header style (oranye + teks tebal)
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'wrapText'   => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        // oranye header (silakan ganti sesuai selera)
                        'color' => ['rgb' => 'F4A460'], // sandy brown
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'E6A77A'],
                        ],
                    ],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(22);

                // Border tipis seluruh tabel
                $sheet->getStyle($fullRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'F1D3BF'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // AutoFilter (munculkan ikon filter di header)
                $sheet->setAutoFilter("A1:{$highestCol}1");

                // Conditional formatting untuk "banded rows" (selang-seling)
                // Warna baris genap: peach muda seperti screenshot
                $cond = new Conditional();
                $cond->setConditionType(Conditional::CONDITION_EXPRESSION)
                    ->addCondition('MOD(ROW(),2)=0');
                $cond->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FDE9DE'); // peach muda
                $cond->getStyle()->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('000000'));

                $conditionalStyles = $sheet->getStyle($dataRange)->getConditionalStyles();
                $conditionalStyles[] = $cond;
                $sheet->getStyle($dataRange)->setConditionalStyles($conditionalStyles);

                // (Opsional) rata tengah beberapa kolom angka
                foreach (['A', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K'] as $col) {
                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // (Opsional) format persen untuk kolom L
                $sheet->getStyle("K2:K{$highestRow}")
                    ->getNumberFormat()->setFormatCode('0.00 " %"');
            }
        ];
    }
}
