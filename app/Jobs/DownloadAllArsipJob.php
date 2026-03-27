<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\DownloadJob;
use ZipArchive;
use Carbon\Carbon;

class DownloadAllArsipJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 7200; // 2 hours
    public $tries = 1;

    protected $jobId;
    protected $filters;

    public function __construct($jobId, $filters = [])
    {
        $this->jobId = $jobId;
        $this->filters = $filters;
    }

    public function handle()
    {
        try {
            set_time_limit(0);
            ini_set('memory_limit', '2048M');

            $downloadJob = DownloadJob::where('job_id', $this->jobId)->first();
            
            if (!$downloadJob) {
                Log::error("Download job not found: {$this->jobId}");
                return;
            }

            $downloadJob->update(['status' => 'processing']);
            Log::info("Starting download job: {$this->jobId}");

            $assetsPath = env('ASSETS_PATH', 'D:\xampp\htdocs\sipegpcn');
            
            // Buat ZIP
            $zip = new ZipArchive;
            $zipFileName = 'Arsip_All_Pegawai_' . now()->format('YmdHis') . '.zip';
            $tempDir = public_path('temp');
            $zipPath = $tempDir . DIRECTORY_SEPARATOR . $zipFileName;

            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0777, true);
            }

            $openResult = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
            
            if ($openResult !== TRUE) {
                throw new \Exception("Failed to create ZIP. Error code: {$openResult}");
            }

            $totalFiles = 0;
            $missingFiles = 0;
            $processedPegawai = 0;

            // Hitung total pegawai terlebih dahulu
            $totalPegawaiQuery = $this->buildQuery();
            $totalPegawai = $totalPegawaiQuery->count();
            
            $downloadJob->update(['total_pegawai' => $totalPegawai]);

            // Process in chunks
            $this->buildQuery()->chunk(50, function ($pegawais) use (
                $zip, 
                $assetsPath, 
                &$totalFiles, 
                &$missingFiles, 
                &$processedPegawai, 
                $downloadJob
            ) {
                foreach ($pegawais as $pegawai) {
                    $pegawaiFolder = $pegawai->nip . '_' . $this->sanitizeFilename($pegawai->nama);

                    // Process Foto
                    if ($pegawai->foto) {
                        $fotoPath = $assetsPath . DIRECTORY_SEPARATOR . $pegawai->foto;
                        if (file_exists($fotoPath)) {
                            $extension = pathinfo($fotoPath, PATHINFO_EXTENSION);
                            $fileName = $pegawaiFolder . '/FOTO.' . $extension;
                            $zip->addFile($fotoPath, $fileName);
                            $totalFiles++;
                        } else {
                            $missingFiles++;
                            Log::warning("File not found: {$fotoPath}");
                        }
                    }

                    // Process KTP
                    if ($pegawai->ktp) {
                        $ktpPath = $assetsPath . DIRECTORY_SEPARATOR . $pegawai->ktp;
                        if (file_exists($ktpPath)) {
                            $extension = pathinfo($ktpPath, PATHINFO_EXTENSION);
                            $fileName = $pegawaiFolder . '/KTP.' . $extension;
                            $zip->addFile($ktpPath, $fileName);
                            $totalFiles++;
                        } else {
                            $missingFiles++;
                        }
                    }

                    // Process KK
                    if ($pegawai->kk) {
                        $kkPath = $assetsPath . DIRECTORY_SEPARATOR . $pegawai->kk;
                        if (file_exists($kkPath)) {
                            $extension = pathinfo($kkPath, PATHINFO_EXTENSION);
                            $fileName = $pegawaiFolder . '/KK.' . $extension;
                            $zip->addFile($kkPath, $fileName);
                            $totalFiles++;
                        } else {
                            $missingFiles++;
                        }
                    }

                    // Process Ijazah
                    if ($pegawai->ijazah) {
                        $ijazahPath = $assetsPath . DIRECTORY_SEPARATOR . $pegawai->ijazah;
                        if (file_exists($ijazahPath)) {
                            $extension = pathinfo($ijazahPath, PATHINFO_EXTENSION);
                            $fileName = $pegawaiFolder . '/IJAZAH.' . $extension;
                            $zip->addFile($ijazahPath, $fileName);
                            $totalFiles++;
                        } else {
                            $missingFiles++;
                        }
                    }

                    $processedPegawai++;
                }

                // Update progress setiap chunk
                $downloadJob->update([
                    'processed_pegawai' => $processedPegawai,
                    'total_files' => $totalFiles,
                    'missing_files' => $missingFiles
                ]);

                Log::info("Progress: {$processedPegawai} / {$downloadJob->total_pegawai} pegawai processed");
            });

            // Tambahkan file info
            $infoContent = "Download Date: " . now()->format('Y-m-d H:i:s') . "\n";
            $infoContent .= "Total Pegawai: " . $processedPegawai . "\n";
            $infoContent .= "Total Files: " . $totalFiles . "\n";
            $infoContent .= "Missing Files: " . $missingFiles . "\n";
            $zip->addFromString('_INFO.txt', $infoContent);

            $zip->close();

            // Update job status
            $downloadJob->update([
                'status' => 'completed',
                'filename' => $zipFileName,
                'processed_pegawai' => $processedPegawai,
                'total_files' => $totalFiles,
                'missing_files' => $missingFiles
            ]);

            Log::info("Download job completed: {$this->jobId}");

        } catch (\Exception $e) {
            Log::error("Download job failed: {$this->jobId} - " . $e->getMessage());
            Log::error($e->getTraceAsString());

            if (isset($downloadJob)) {
                $downloadJob->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage()
                ]);
            }
        }
    }

    private function buildQuery()
    {
        $query = DB::table('serkom_realtime')
            ->leftJoin('arsip', 'serkom_realtime.nip', '=', 'arsip.nip')
            ->select(
                'serkom_realtime.nip',
                'serkom_realtime.nama',
                'arsip.foto',
                'arsip.ktp',
                'arsip.kk',
                'arsip.ijazah'
            )
            ->whereNotNull('arsip.nip')
            ->where(function($q) {
                $q->whereNotNull('arsip.foto')
                  ->orWhereNotNull('arsip.ktp')
                  ->orWhereNotNull('arsip.kk')
                  ->orWhereNotNull('arsip.ijazah');
            });

        // Apply filters
        if (!empty($this->filters['unit_kerja'])) {
            $query->where('serkom_realtime.unit_kerja', $this->filters['unit_kerja']);
        }

        if (!empty($this->filters['nips'])) {
            $query->whereIn('serkom_realtime.nip', $this->filters['nips']);
        }

        if (!empty($this->filters['limit'])) {
            $query->limit($this->filters['limit']);
        }

        return $query;
    }

    private function sanitizeFilename($filename)
    {
        $filename = preg_replace('/[^A-Za-z0-9\-_]/', '_', $filename);
        return substr($filename, 0, 50);
    }

    public function failed(\Exception $exception)
    {
        Log::error("Download job permanently failed: {$this->jobId}");
        
        $downloadJob = DownloadJob::where('job_id', $this->jobId)->first();
        if ($downloadJob) {
            $downloadJob->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage()
            ]);
        }
    }
}