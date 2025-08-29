<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RekapLemburExport implements FromCollection, WithHeadings, WithColumnWidths, WithEvents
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
            'Tanggal',
            'Jam Masuk',
            'Lokasi Masuk',
            'Foto Masuk',
            'Jam Pulang',
            'Lokasi Pulang',
            'Foto Pulang',
            'Status',
            'Catatan',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 32,
            'C' => 32,
            'D' => 32,
            'E' => 32,
            'F' => 32,
            'G' => 32,
            'H' => 32,
            'I' => 32,
            'J' => 32,
            'K' => 32,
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
            }
        ];
    }
}
