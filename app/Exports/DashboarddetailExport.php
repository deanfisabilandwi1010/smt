<?php

namespace App\Exports;

use App\Models\Laptalentam;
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

class DashboarddetailExport implements FromQuery, WithColumnFormatting, WithHeadings, WithChunkReading, WithMapping, ShouldAutoSize, WithColumnWidths, WithEvents
{
    use Exportable;
    protected int $no = 0;
    public function  __construct($jenisnya)
    {
        $this->jenisnya = $jenisnya;        
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $jenis = $this->jenisnya;

                $mapJudul = [
                    // WAJIB / AKTIF / HABIS
                    'wajib'          => 'Rincian Pegawai Wajib Sertifikasi',
                    'aktif'          => 'Rincian Sertifikat Aktif',
                    'habis'          => 'Rincian Sertifikat Expire',

                    // HABIS (STATUS)
                    'waiting-habis'  => 'Rincian Sertifikat Expire - Status : Belum Pengajuan',
                    'usulan-habis'   => 'Rincian Sertifikat Expire - Status : Diusulkan',
                    'jadwal-habis'   => 'Rincian Sertifikat Expire - Status : Menunggu Jadwal',
                    'progress-habis' => 'Rincian Sertifikat Expire - Status : Proses',

                    // BELUM
                    'belum'          => 'Rincian Belum Bersertifikasi',
                    'waiting-belum'  => 'Rincian Belum Bersertifikasi - Status : Belum Pengajuan',
                    'usulan-belum'   => 'Rincian Belum Bersertifikasi - Status : Diusulkan',
                    'jadwal-belum'   => 'Rincian Belum Bersertifikasi - Status : Menunggu Jadwal',
                    'progress-belum' => 'Rincian Belum Bersertifikasi - Status : Proses',

                    // 90 HARI
                    '90'             => 'Rincian Sertifikat Expire 60-90 hari',
                    'waiting-90'     => 'Rincian Sertifikat Expire 60-90 hari - Status : Belum Pengajuan',
                    'usulan-90'      => 'Rincian Sertifikat Expire 60-90 hari - Status : Diusulkan',
                    'jadwal-90'      => 'Rincian Sertifikat Expire 60-90 hari - Status : Menunggu Jadwal',
                    'progress-90'    => 'Rincian Sertifikat Expire 60-90 hari - Status : Proses',

                    // 60 HARI
                    '60'             => 'Rincian Sertifikat Expire 30-60 hari',
                    'waiting-60'     => 'Rincian Sertifikat Expire 30-60 hari - Status : Belum Pengajuan',
                    'usulan-60'      => 'Rincian Sertifikat Expire 30-60 hari - Status : Diusulkan',
                    'jadwal-60'      => 'Rincian Sertifikat Expire 30-60 hari - Status : Menunggu Jadwal',
                    'progress-60'    => 'Rincian Sertifikat Expire 30-60 hari - Status : Proses',

                    // 30 HARI
                    '30'             => 'Rincian Sertifikat Expire 0-30 hari',
                    'waiting-30'     => 'Rincian Sertifikat Expire 0-30 hari - Status : Belum Pengajuan',
                    'usulan-30'      => 'Rincian Sertifikat Expire 0-30 hari - Status : Diusulkan',
                    'jadwal-30'      => 'Rincian Sertifikat Expire 0-30 hari - Status : Menunggu Jadwal',
                    'progress-30'    => 'Rincian Sertifikat Expire 0-30 hari - Status : Proses',
                ];
                $judul = $mapJudul[$jenis] ?? 'Rincian Data Sertifikasi';              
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
        $query = DB::table('serkom_realtime as sr')
            ->select([
                'sr.nip',
                'sr.nama',
                'sr.jabatan',
                'sr.okupasi',
                'sr.no_sertifikat',
                'sr.tgl_berlaku',
                'sr.tgl_berakhir',
                'sr.hari',
                'b.nama_region',
                'c.nama_cabang',
                'ps.blth',
                'ps.no_spk',
                'ps.status',
                'ps.lembaga_sertifikasi',
                'ps.keterangan',
                'sr.hari'
            ])
            ->leftJoin('master_region as b', 'b.kd_region', '=', 'sr.kd_region')
            ->leftJoin('master_cabang as c', 'c.kd_cabang', '=', 'sr.kd_cabang')
            ->leftJoin('pengajuan_sertifikasi as ps', function ($join) {
                $join->on('sr.nip', '=', 'ps.nip')
                     ->whereRaw('ps.blth = (SELECT MAX(blth) FROM pengajuan_sertifikasi)');
            })
            ->whereRaw('LENGTH(sr.nip) > 5')
            ->where('sr.kelompok', 'TEKNIK')
            ->where('sr.wajib_sertifikasi', 'WAJIB');

        $this->applyJenisFilter($query);

        return $query->orderBy('sr.nama');
    }

    protected function applyJenisFilter($query): void
    {
        $expiredWithCert = function ($q) {
            $q->whereNotNull('sr.tgl_berakhir')
              ->where('sr.tgl_berakhir', '!=', '')
              ->whereNotNull('sr.no_sertifikat')
              ->where('sr.no_sertifikat', '!=', '');
        };

        $belumSertif = function ($q) {
            $q->whereNull('sr.tgl_berakhir')
              ->orWhere('sr.tgl_berakhir', '')
              ->orWhereNull('sr.no_sertifikat')
              ->orWhere('sr.no_sertifikat', '');
        };

        switch ($this->jenisnya) {

            /** ========== HABIS ========== */
            case 'aktif':
                $query->where($expiredWithCert)
                      ->where('sr.hari', '>=', 0);
                break;

            case 'habis':
                $query->where($expiredWithCert)
                      ->where('sr.hari', '<', 0);
                break;

            case 'waiting-habis':
                $query->where($expiredWithCert)
                      ->where('sr.hari', '<', 0)
                      ->whereNull('ps.status');
                break;

            case 'usulan-habis':
                $query->where($expiredWithCert)
                      ->where('sr.hari', '<', 0)
                      ->where('ps.status', 'like', '%diusulkan%');
                break;

            case 'jadwal-habis':
                $query->where($expiredWithCert)
                      ->where('sr.hari', '<', 0)
                      ->where('ps.status', 'like', '%jadwal%');
                break;

            case 'progress-habis':
                $query->where($expiredWithCert)
                      ->where('sr.hari', '<', 0)
                      ->whereNotNull('ps.status')
                      ->where('ps.status', 'not like', '%jadwal%')
                      ->where('ps.status', 'not like', '%diusulkan%');
                break;

            /** ========== BELUM ========== */
            case 'belum':
                $query->where($belumSertif);
                break;

            case 'waiting-belum':
                $query->where($belumSertif)
                      ->whereNull('ps.status');
                break;

            case 'usulan-belum':
                $query->where($belumSertif)
                      ->where('ps.status', 'like', '%diusulkan%');
                break;

            case 'jadwal-belum':
                $query->where($belumSertif)
                      ->where('ps.status', 'like', '%jadwal%');
                break;

            case 'progress-belum':
                $query->where($belumSertif)
                      ->whereNotNull('ps.status')
                      ->where('ps.status', 'not like', '%jadwal%')
                      ->where('ps.status', 'not like', '%diusulkan%');
                break;

            /** ========== RANGE ========== */
            case '90':
                $query->whereBetween('sr.hari', [61, 90]);
                break;

            case '60':
                $query->whereBetween('sr.hari', [31, 60]);
                break;

            case '30':
                $query->whereBetween('sr.hari', [1, 30]);
                break;
        }
    }
}