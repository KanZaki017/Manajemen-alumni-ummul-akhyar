<?php

namespace App\Exports;

use App\Models\Alumni;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AlumniPerAngkatanExport implements FromQuery, WithHeadings, WithMapping, WithTitle, WithColumnWidths, WithEvents
{
    use Exportable;

    protected $angkatan;

    public function __construct($angkatan)
    {
        $this->angkatan = $angkatan;
    }

    public function query()
    {
        return Alumni::query()
            ->where('angkatan', $this->angkatan)
            ->orderBy('nama', 'asc');
    }

    public function title(): string
    {
        return "Data Alumni Tahun " . $this->angkatan;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 3,     // No
            'B' => 15.8,  // NIS Lokal
            'C' => 11.45, // NISN
            'D' => 27.5,  // Nama Lengkap
            'E' => 22.8,  // Jenis Kelamin
            'F' => 22.45, // Tempat Lahir
            'G' => 21.7,  // Tanggal Lahir
            'H' => 12.45, // Password
            'I' => 30,    // Alamat Siswa
            'J' => 7.2,   // Agama
            'K' => 14.7,  // Status Keluarga
            'L' => 9.2,   // Anak Ke
            'M' => 4.3,   // Nomor HP
            'N' => 29.8,  // Sekolah Asal
            'O' => 10.45, // Tanggal Diterima
            'P' => 8.45,  // Tingkat Awal
            'Q' => 27,    // Nama Ayah
            'R' => 29.2,  // Nama Ibu
            'S' => 20.5,  // Pekerjaan Ayah
            'T' => 20,    // Pekerjaan Ibu
            'U' => 27,    // Alamat Orang Tua
            'V' => 32.5,  // Nama Wali
            'W' => 20.5,  // Pekerjaan Wali
            'X' => 27.3,  // Alamat Wali
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS Lokal',
            'NISN',
            'Nama Lengkap',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Password',
            'Alamat Siswa',
            'Agama',
            'Status Keluarga',
            'Anak Ke',
            'Nomor HP',
            'Sekolah Asal',
            'Tanggal Diterima',
            'Tingkat Awal',
            'Nama Ayah',
            'Nama Ibu',
            'Pekerjaan Ayah',
            'Pekerjaan Ibu',
            'Alamat Orang Tua',
            'Nama Wali',
            'Pekerjaan Wali',
            'Alamat Wali',
        ];
    }

    public function map($alumni): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $alumni->nis_lokal,
            $alumni->nisn,
            $alumni->nama,
            $alumni->jenis_kelamin,
            $alumni->tempat_lahir,
            $alumni->tanggal_lahir ? date('d-m-Y', strtotime($alumni->tanggal_lahir)) : '',
            $alumni->nisn ? substr($alumni->nisn, -6) : '',
            $alumni->alamat,
            $alumni->agama,
            $alumni->status_keluarga,
            $alumni->anak_ke,
            $alumni->no_hp,
            $alumni->sekolah_asal,
            $alumni->tanggal_terima ? date('d-m-Y', strtotime($alumni->tanggal_terima)) : '',
            $alumni->tingkat_awal,
            $alumni->nama_ayah,
            $alumni->nama_ibu,
            $alumni->pekerjaan_ayah,
            $alumni->pekerjaan_ibu,
            $alumni->alamat_orang_tua,
            $alumni->nama_wali,
            $alumni->pekerjaan_wali,
            $alumni->alamat_wali,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                
                // 1. Styling Header Row (Baris 1)
                $headerRange = 'A1:X1';
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'size' => 11,
                        'bold' => true,
                        'color' => ['argb' => 'FF000000'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFE5E7EB'], // Abu-abu muda
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(30);

                // 2. Wrap Text for Header (Anak Ke & Tingkat Awal)
                $sheet->getStyle('L1')->getAlignment()->setWrapText(true);
                $sheet->getStyle('P1')->getAlignment()->setWrapText(true);

                // 3. Thin Borders for ALL active cells (Header + Data)
                $fullRange = 'A1:X' . $highestRow;
                $sheet->getStyle($fullRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => 'FF6B7280'],
                        ],
                    ],
                ]);
                
                // Set default font for all data rows
                if ($highestRow > 1) {
                    $dataRange = 'A2:X' . $highestRow;
                    $sheet->getStyle($dataRange)->applyFromArray([
                        'font' => [
                            'name' => 'Calibri',
                            'size' => 11,
                            'bold' => false,
                            'color' => ['argb' => 'FF000000'],
                        ],
                    ]);

                    // 4. Center alignment specifically for data rows in NIS Lokal (B), NISN (C), Jenis Kelamin (E), Anak Ke (L)
                    $centerCols = ['B', 'C', 'E', 'L'];
                    foreach ($centerCols as $col) {
                        $colRange = $col . '2:' . $col . $highestRow;
                        $sheet->getStyle($colRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }
                }
            },
        ];
    }
}
