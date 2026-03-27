<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
// use Maatwebsite\Excel\Sheet;
use Illuminate\Support\Facades\DB;

// use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Database\Eloquent\Builder;

class DashboardpengajuanExport implements FromQuery, WithColumnFormatting, WithHeadings, WithChunkReading, WithMapping, ShouldAutoSize, WithColumnWidths, WithEvents
{
    use Exportable;
    protected int $no = 0;
    public function  __construct($jenisnya2)
    {
        $this->jenisnya = $jenisnya2;        
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $jenis = $this->jenisnya;

                $mapJudul = [
                    'pengajuan'          => 'Rincian Data Pengajuan',
                    'usulan-pengajuan'   => 'Rincian Data Pengajuan - Status : Diusulkan',
                    'jadwal-pengajuan'   => 'Rincian Data Pengajuan - Status : Menunggu Jadwal',
                    'progress-pengajuan' => 'Rincian Data Pengajuan - Status : Proses',
                ];
                $judul = $mapJudul[$jenis] ?? 'Rincian Data Pengajuan';              
                $cellRangenya1 = 'A1:M1';
                $event->sheet->insertNewRowBefore(1);
                $event->sheet->mergeCells('A1:M1');
                $event->sheet->setCellValue('A1',$judul);
                $event->sheet->getDelegate()->getStyle($cellRangenya1)->getAlignment()->setHorizontal('center');

                $event->sheet->getDelegate()->getStyle('A2:M2')
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('b4abab');
                $cellRange = 'A:M'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange)->getAlignment()->setWrapText(true);
                $cellRange1 = 'A2:J2'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange1)->getAlignment()->setHorizontal('center');
                $cellRange2 = 'A:J'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange2)->getAlignment()->setVertical('top');
            },
        ];
    }
    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 25,
            'C' => 25,
            'D' => 20,
            'E' => 25,
            'F' => 30,
            'G' => 25,
            'H' => 15,
            'I' => 15,
            'J' => 15,
            'K' => 25,
            'L' => 25,
            'M' => 25,
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Region',
            'Cabang',
            'No Induk',
            'Nama',
            'Okupasi',
            'No Sertifikat',
            'Berlaku',
            'Berakhir',
            'Hari',
            'Status Pengajuan',
            'Lembaga Sertifikasi',
            'Keterangan',
        ];
    }

    public function map($row): array
    {
        return [
            ++$this->no,
            $row->nama_region,
            $row->nama_cabang,
            $row->nip,
            $row->nama,
            $row->okupasi,
            $row->no_sertifikat,
            $row->tgl_berlaku,
            $row->tgl_berakhir,
            $row->hari,
            $row->status,
            $row->lembaga_sertifikasi,
            $row->keterangan
        ];
    }

    /**
     * Chunk besar = aman memory
     */
    public function chunkSize(): int
    {
        return 1000;
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_NUMBER,
            'B' => NumberFormat::FORMAT_TEXT,
            'C' => NumberFormat::FORMAT_TEXT,
            'D' => NumberFormat::FORMAT_TEXT,
            'E' => NumberFormat::FORMAT_TEXT,
            'F' => NumberFormat::FORMAT_TEXT,
            'G' => NumberFormat::FORMAT_TEXT,
            'H' => NumberFormat::FORMAT_TEXT,
            'I' => NumberFormat::FORMAT_TEXT,
            'J' => NumberFormat::FORMAT_TEXT,
            'K' => NumberFormat::FORMAT_TEXT,
            'L' => NumberFormat::FORMAT_TEXT,
            'M' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function query()
    {
        $maxBlth = DB::table('pengajuan_sertifikasi')->max('blth');
        $query = DB::table('pengajuan_sertifikasi as ps')
            ->select([
                'ps.id',
                'ps.nip',
                'ps.nama',
                'ps.jabatan',
                'ps.kd_region',
                'sr.okupasi',
                'sr.no_sertifikat',
                'sr.tgl_berlaku',
                'sr.tgl_berakhir',
                'sr.hari',
                'r.nama_region',

                'dp.kd_cabang',
                'c.nama_cabang',

                'ps.blth',
                'ps.no_spk',
                'ps.status',
                'ps.lembaga_sertifikasi',
                'ps.keterangan'
            ])

            ->leftJoin('master_region as r', 'r.kd_region', '=', 'ps.kd_region')
            ->leftJoin('data_pegawai as dp', 'dp.nip', '=', 'ps.nip')
            ->leftJoin('master_cabang as c', 'c.kd_cabang', '=', 'dp.kd_cabang')
            ->leftJoin('serkom_realtime as sr', 'sr.nip', '=', 'ps.nip')
            ->where('ps.blth', $maxBlth);        

        $this->applyJenisFilter($query);

        return $query->orderBy('ps.nama');
    }

    protected function applyJenisFilter($query): void
    {
        switch ($this->jenisnya) {
            case 'pengajuan':
                break;

            case 'usulan-pengajuan':
                $query->where('ps.status', 'like', '%diusulkan%');
                break;

            case 'jadwal-pengajuan':
                $query->where('ps.status', 'like', '%jadwal%');
                break;

            case 'progress-pengajuan':
                $query->where('ps.status', 'not like', '%jadwal%')
                    ->where('ps.status', 'not like', '%diusulkan%');
                break;
        }
    }
}