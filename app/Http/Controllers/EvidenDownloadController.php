<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use ZipArchive;

class EvidenDownloadController extends Controller
{
    protected int $batchSize = 300;

    protected array $fileColumns = [
        'foto',
        'scan_ijazah',
        'scan_sertifikat'
    ];

    protected string $arsipBasePath = 'D:/xampp/sipegpcn/assets/arsip';

    /* ===============================
     * BASE QUERY (FILTER STABIL)
     * =============================== */
    private function baseQuery(Request $request)
    {
        $jenis  = $request->jenis ?? 'semua';
        $region = $request->kd_region ?? 'semua';

        return DB::table('arsip as ar')
            ->leftJoin('serkom_realtime as a', function ($join) use ($jenis, $region) {
                $join->on('ar.nip', '=', 'a.nip');

                if ($region !== 'semua') {
                    $join->where('a.kd_region', $region);
                }

                if ($jenis !== 'semua') {
                    match ($jenis) {
                        'aktif'     => $join->where('a.hari', '>=', 0),
                        'expire'    => $join->where('a.hari', '<', 0),
                        'expire-90' => $join->whereBetween('a.hari', [61, 90]),
                        'expire-60' => $join->whereBetween('a.hari', [31, 60]),
                        'expire-30' => $join->whereBetween('a.hari', [0, 30]),
                        'belum'     => $join->whereNull('a.no_sertifikat'),
                        default     => null,
                    };
                }
            })
            ->select('ar.*', 'a.kd_region', 'a.hari');
    }

    /* ===============================
     * START DOWNLOAD
     * =============================== */
    public function start(Request $request)
    {
        $query = $this->baseQuery($request)->orderBy('ar.nip');
        $total = (clone $query)->count();

        $totalBatch = (int) ceil($total / $this->batchSize);

        Cache::put('download_progress', [
            'current' => 0,
            'total'   => $totalBatch,
            'status'  => 'ready'
        ], now()->addHours(1));

        return response()->json(['totalBatch' => $totalBatch]);
    }

    /* ===============================
     * GENERATE ZIP PER BATCH
     * =============================== */
    public function generate(Request $request, int $batch)
    {
        $query = $this->baseQuery($request)->orderBy('ar.nip');
        $offset = ($batch - 1) * $this->batchSize;

        $rows = (clone $query)
            ->offset($offset)
            ->limit($this->batchSize)
            ->get();

        if ($rows->isEmpty()) {
            return response()->json(['error' => 'Batch kosong'], 404);
        }

        $zipDir = storage_path('app/zip');
        if (!is_dir($zipDir)) mkdir($zipDir, 0777, true);

        $zipPath = "{$zipDir}/eviden_batch_{$batch}.zip";

        if (!file_exists($zipPath)) {
            $zip = new ZipArchive();
            $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

            foreach ($rows as $row) {
                foreach ($this->fileColumns as $col) {
                    if (empty($row->$col)) continue;

                    $filePath = $this->arsipBasePath . '/' . ltrim($row->$col, '/');
                    if (!file_exists($filePath)) continue;

                    $zip->addFile(
                        $filePath,
                        "{$row->kd_region}/{$row->nip}/" . basename($filePath)
                    );
                }
            }
            $zip->close();
        }

        $progress = Cache::get('download_progress');
        $progress['current'] = $batch;
        $progress['status']  = 'running';
        Cache::put('download_progress', $progress, now()->addHours(1));

        return response()->json(['ready' => true]);
    }

    /* ===============================
     * GET PROGRESS
     * =============================== */
    public function progress()
    {
        return response()->json(
            Cache::get('download_progress', [
                'current' => 0,
                'total'   => 0,
                'status'  => 'idle'
            ])
        );
    }

    /* ===============================
     * DOWNLOAD ZIP (SUBDOMAIN NO CF)
     * =============================== */
    public function download(int $batch)
    {
        $path = storage_path("app/zip/eviden_batch_{$batch}.zip");

        if (!file_exists($path)) abort(404);

        return response()->download($path);
    }
}
