<?php

namespace App\Http\Controllers\ERP;

use App\Http\Controllers\Controller;
use App\Models\Datasmt;
use App\Models\Jenissmt;
use App\Models\Kodesmt;
use App\Models\Subjenis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ArchiveController extends Controller
{
    public function searchData(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        $limit = max(1, min((int) $request->query('limit', 12), 24));
        $fetchAll = $request->boolean('all');

        $baseQuery = $this->documentQuery($query);
        $total = (clone $baseQuery)->count();
        $documentsQuery = $fetchAll
            ? $baseQuery
            : $baseQuery->take($limit);

        $documents = $documentsQuery
            ->get()
            ->map(fn (Datasmt $document) => $this->transformDocument($document))
            ->values();

        return response()->json([
            'documents' => $documents,
            'stats' => [
                'total' => $total,
                'active' => $total,
            ],
            'directory' => [
                'divisions' => Jenissmt::query()
                    ->orderBy('jenis')
                    ->get(['kd_jenis', 'jenis'])
                    ->map(fn (Jenissmt $jenis) => [
                        'id' => (string) $jenis->kd_jenis,
                        'name' => $jenis->jenis,
                    ])
                    ->values(),
                'categories' => Subjenis::query()
                    ->orderBy('sub_jenis')
                    ->get(['kd_sub_jenis', 'sub_jenis'])
                    ->map(fn (Subjenis $subJenis) => [
                        'id' => (string) $subJenis->kd_sub_jenis,
                        'name' => $subJenis->sub_jenis,
                    ])
                    ->values(),
            ],
        ]);
    }

    public function directoryData(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        $documents = $this->documentQuery($query)->get();
        $documentsByJenis = $documents
            ->groupBy(fn (Datasmt $document) => (string) ($document->kd_jenis ?? ''));

        $divisions = Jenissmt::query()
            ->orderBy('jenis')
            ->get(['kd_jenis', 'jenis'])
            ->map(function (Jenissmt $jenis) use ($documentsByJenis) {
                $items = $documentsByJenis
                    ->get((string) $jenis->kd_jenis, collect())
                    ->map(fn (Datasmt $document) => $this->transformDirectoryDocument($document))
                    ->values();

                return [
                    'id' => (string) $jenis->kd_jenis,
                    'name' => $jenis->jenis,
                    'total_documents' => $items->count(),
                    'total_views' => $items->sum('views_count'),
                    'documents' => $items,
                ];
            });

        if ($query !== '') {
            $divisions = $divisions->filter(fn (array $division) => ($division['total_documents'] ?? 0) > 0);
        }

        $divisions = $divisions->values();

        return response()->json([
            'divisions' => $divisions,
            'stats' => [
                'divisions' => $divisions->count(),
                'documents' => $divisions->sum('total_documents'),
                'views' => $divisions->sum('total_views'),
            ],
        ]);
    }

    public function formData(): JsonResponse
    {
        return response()->json([
            'options' => [
                'source' => 'smt',
                'source_label' => 'SMT',
                'jenis' => Jenissmt::query()
                    ->orderBy('jenis')
                    ->get(['kd_jenis', 'jenis'])
                    ->map(fn (Jenissmt $jenis) => [
                        'id' => (string) $jenis->kd_jenis,
                        'name' => $jenis->jenis,
                    ])
                    ->values(),
                'sub_jenis' => Subjenis::query()
                    ->orderBy('sub_jenis')
                    ->get(['kd_jenis', 'kd_sub_jenis', 'sub_jenis'])
                    ->map(fn (Subjenis $subJenis) => [
                        'id' => (string) $subJenis->kd_sub_jenis,
                        'kd_jenis' => (string) $subJenis->kd_jenis,
                        'name' => $subJenis->sub_jenis,
                    ])
                    ->values(),
                'kode_smt' => Kodesmt::query()
                    ->orderBy('nama_smt')
                    ->get(['kd_jenis', 'kd_sub_jenis', 'kode_smt', 'nama_smt'])
                    ->map(fn (Kodesmt $kode) => [
                        'id' => (string) $kode->kode_smt,
                        'kd_jenis' => (string) $kode->kd_jenis,
                        'kd_sub_jenis' => (string) $kode->kd_sub_jenis,
                        'name' => $kode->nama_smt,
                    ])
                    ->values(),
            ],
        ]);
    }

    public function documentData(string $id): JsonResponse
    {
        $document = $this->findDocument($id);

        return response()->json([
            'document' => $this->transformDocument($document, true),
        ]);
    }

    public function storeData(Request $request): JsonResponse
    {
        $validated = $this->validateDocument($request);

        if ($request->hasFile('dokumen')) {
            $validated['dokumen'] = $request->file('dokumen')->store(
                'smt/' . $validated['kode_smt'],
                'public'
            );
        }

        $validated['tgl_upload'] = now()->format('Y-m-d');

        $document = Datasmt::create($validated);
        $document = $this->findDocument((string) $document->id);

        return response()->json([
            'message' => 'Dokumen SMT berhasil ditambahkan ke E-Arsip.',
            'document' => $this->transformDocument($document, true),
        ], 201);
    }

    public function updateData(Request $request, string $id): JsonResponse
    {
        $document = $this->findDocument($id);
        $validated = $this->validateDocument($request, true);

        if ($request->hasFile('dokumen')) {
            $this->deleteStoredFile($document->dokumen);

            $validated['dokumen'] = $request->file('dokumen')->store(
                'smt/' . $validated['kode_smt'],
                'public'
            );
        }

        $validated['tgl_upload'] = now()->format('Y-m-d');

        $document->update($validated);
        $document = $this->findDocument((string) $document->id);

        return response()->json([
            'message' => 'Dokumen SMT berhasil diperbarui.',
            'document' => $this->transformDocument($document, true),
        ]);
    }

    public function destroyData(string $id): JsonResponse
    {
        $document = $this->findDocument($id);

        $this->deleteStoredFile($document->dokumen);
        $document->delete();

        return response()->json([
            'message' => 'Dokumen SMT berhasil dihapus dari E-Arsip.',
        ]);
    }

    public function preview(string $id)
    {
        $document = $this->findDocument($id);
        $file = $this->resolveDocumentFile($document);

        if ($file === null) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        if (($file['is_remote'] ?? false) === true) {
            return redirect()->away($file['path']);
        }

        return response()->file($file['path'], [
            'Content-Type' => $file['mime'] ?? 'application/octet-stream',
        ]);
    }

    public function download(string $id)
    {
        $document = $this->findDocument($id);
        $file = $this->resolveDocumentFile($document);

        if ($file === null) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        if (($file['is_remote'] ?? false) === true) {
            return redirect()->away($file['path']);
        }

        return response()->download(
            $file['path'],
            $file['name'] ?? basename($file['path'])
        );
    }

    private function documentQuery(?string $query = null)
    {
        return Datasmt::query()
            ->select([
                'data_smt.*',
                'jenis_smt.jenis as jenis_name',
                'sub_jenis_smt.sub_jenis as sub_jenis_name',
                'kode_smt.nama_smt as nama_smt',
            ])
            ->leftJoin('jenis_smt', 'data_smt.kd_jenis', '=', 'jenis_smt.kd_jenis')
            ->leftJoin('sub_jenis_smt', function ($join) {
                $join->on('data_smt.kd_sub_jenis', '=', 'sub_jenis_smt.kd_sub_jenis')
                    ->on('data_smt.kd_jenis', '=', 'sub_jenis_smt.kd_jenis');
            })
            ->leftJoin('kode_smt', function ($join) {
                $join->on('data_smt.kode_smt', '=', 'kode_smt.kode_smt')
                    ->on('data_smt.kd_sub_jenis', '=', 'kode_smt.kd_sub_jenis')
                    ->on('data_smt.kd_jenis', '=', 'kode_smt.kd_jenis');
            })
            ->when($query, function ($builder, $search) {
                $builder->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('kode_smt.nama_smt', 'like', '%' . $search . '%')
                        ->orWhere('data_smt.kode_smt', 'like', '%' . $search . '%')
                        ->orWhere('data_smt.uraian', 'like', '%' . $search . '%')
                        ->orWhere('jenis_smt.jenis', 'like', '%' . $search . '%')
                        ->orWhere('sub_jenis_smt.sub_jenis', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('data_smt.tgl_upload')
            ->orderByDesc('data_smt.id');
    }

    private function findDocument(string $id): Datasmt
    {
        $recordId = $this->extractRecordId($id);

        return $this->documentQuery()
            ->where('data_smt.id', $recordId)
            ->firstOrFail();
    }

    private function transformDocument(Datasmt $document, bool $withDetail = false): array
    {
        $resolvedFile = $withDetail ? $this->resolveDocumentFile($document) : null;
        $payload = [
            'id' => $this->sourceId($document),
            'source' => 'smt',
            'source_label' => 'SMT',
            'source_record_id' => (string) $document->id,
            'no_peraturan' => (string) $document->kode_smt,
            'judul_peraturan' => $document->nama_smt ?: ((string) $document->kode_smt ?: 'Dokumen SMT'),
            'keterangan' => $document->uraian,
            'aktif' => '1',
            'kd_jenis' => (string) $document->kd_jenis,
            'kd_sub_jenis' => (string) $document->kd_sub_jenis,
            'kode_smt' => (string) $document->kode_smt,
            'nama_smt' => $document->nama_smt,
            'tanggal_ditetapkan' => $this->normalizeDate($document->tgl_upload),
            'tanggal_berlaku' => $this->normalizeDate($document->tgl_upload),
            'tanggal_tidak_berlaku' => null,
            'tgl_upload' => $this->normalizeDate($document->tgl_upload),
            'divisi' => $document->jenis_name,
            'kategori' => $document->sub_jenis_name,
            'klasifikasi' => 'SMT',
            'subkategori' => $document->sub_jenis_name ?: ((string) $document->kode_smt),
            'akses_files_count' => 0,
        ];

        if (! $withDetail) {
            return $payload;
        }

        return array_merge($payload, [
            'dokumen' => $document->dokumen,
            'eviden' => $document->dokumen,
            'eviden_name' => $resolvedFile['name'] ?? ($document->dokumen ? basename((string) $document->dokumen) : null),
            'file_type' => $this->fileType($document->dokumen),
            'can_preview_inline' => strtolower($this->fileExtension($resolvedFile['name'] ?? (string) $document->dokumen)) === 'pdf',
            'file_available' => $resolvedFile !== null,
        ]);
    }

    private function transformDirectoryDocument(Datasmt $document): array
    {
        return [
            'id' => $this->sourceId($document),
            'source' => 'smt',
            'source_label' => 'SMT',
            'jenis_id' => (string) $document->kd_jenis,
            'jenis_name' => $document->jenis_name,
            'sub_jenis_id' => (string) $document->kd_sub_jenis,
            'sub_jenis_name' => $document->sub_jenis_name,
            'kode_smt' => (string) $document->kode_smt,
            'kode_smt_name' => $document->nama_smt,
            'title' => $document->nama_smt ?: ((string) $document->kode_smt ?: 'Dokumen SMT'),
            'number' => (string) $document->kode_smt,
            'date' => $this->normalizeDate($document->tgl_upload),
            'file_type' => $this->fileType($document->dokumen),
            'views_count' => 0,
            'description' => $document->uraian,
            'active' => true,
        ];
    }

    private function validateDocument(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'kd_jenis' => ['required', 'exists:jenis_smt,kd_jenis'],
            'kd_sub_jenis' => [
                'required',
                function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                    $exists = Subjenis::query()
                        ->where('kd_jenis', $request->input('kd_jenis'))
                        ->where('kd_sub_jenis', $value)
                        ->exists();

                    if (! $exists) {
                        $fail('Sub Jenis SMT tidak sesuai dengan Jenis SMT yang dipilih.');
                    }
                },
            ],
            'kode_smt' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                    $manualMode = $request->boolean('kode_smt_is_manual');

                    if ($manualMode) {
                        return;
                    }

                    $exists = Kodesmt::query()
                        ->where('kd_jenis', $request->input('kd_jenis'))
                        ->where('kd_sub_jenis', $request->input('kd_sub_jenis'))
                        ->where('kode_smt', $value)
                        ->exists();

                    if (! $exists) {
                        $fail('Kode SMT tidak sesuai dengan master SMT untuk jenis yang dipilih.');
                    }
                },
            ],
            'kode_smt_is_manual' => ['nullable', 'boolean'],
            'uraian' => ['nullable', 'string'],
            'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:20480'],
        ];

        if ($isUpdate) {
            $rules['dokumen'] = ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:20480'];
        }

        $validated = $request->validate($rules);
        unset($validated['kode_smt_is_manual']);

        return $validated;
    }

    private function sourceId(Datasmt $document): string
    {
        return 'smt:' . $document->id;
    }

    private function extractRecordId(string $id): int
    {
        $recordId = str_starts_with($id, 'smt:') ? substr($id, 4) : $id;

        abort_unless(is_numeric($recordId), 404, 'Dokumen SMT tidak ditemukan.');

        return (int) $recordId;
    }

    private function normalizeDate(?string $date): ?string
    {
        if ($date === null || trim($date) === '') {
            return null;
        }

        foreach (['Y-m-d', 'Y-m-d H:i:s', 'd/m/Y', 'd-m-Y'] as $format) {
            try {
                return Carbon::createFromFormat($format, $date)->format('Y-m-d');
            } catch (\Throwable) {
                continue;
            }
        }

        try {
            return Carbon::parse($date)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function resolveDocumentFile(Datasmt $document): ?array
    {
        $rawPath = trim((string) $document->dokumen);

        if ($rawPath === '') {
            return null;
        }

        if (filter_var($rawPath, FILTER_VALIDATE_URL)) {
            return [
                'path' => $rawPath,
                'name' => basename(parse_url($rawPath, PHP_URL_PATH) ?: $rawPath),
                'mime' => 'application/octet-stream',
                'is_remote' => true,
            ];
        }

        $publicDiskPath = $this->extractPublicDiskPath($rawPath);
        $candidates = array_filter(array_unique([
            $publicDiskPath && Storage::disk('public')->exists($publicDiskPath)
                ? Storage::disk('public')->path($publicDiskPath)
                : null,
            public_path(ltrim($rawPath, '/')),
            public_path(ltrim(str_replace('public/', '', $rawPath), '/')),
            public_path(ltrim(str_replace('public/', 'storage/', $rawPath), '/')),
            public_path(ltrim(str_replace('public/', 'eviden/', $rawPath), '/')),
            storage_path('app/' . ltrim($rawPath, '/')),
            storage_path('app/public/' . ltrim(str_replace(['public/', 'storage/'], '', $rawPath), '/')),
        ]));

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return [
                    'path' => $candidate,
                    'name' => basename($candidate),
                    'mime' => File::mimeType($candidate) ?: 'application/octet-stream',
                    'is_remote' => false,
                ];
            }
        }

        return null;
    }

    private function extractPublicDiskPath(?string $path): ?string
    {
        if ($path === null || trim($path) === '' || filter_var($path, FILTER_VALIDATE_URL)) {
            return null;
        }

        $normalized = ltrim(trim($path), '/');

        if (str_starts_with($normalized, 'public/')) {
            return substr($normalized, 7);
        }

        if (str_starts_with($normalized, 'storage/')) {
            return substr($normalized, 8);
        }

        return $normalized;
    }

    private function deleteStoredFile(?string $path): void
    {
        $publicDiskPath = $this->extractPublicDiskPath($path);

        if ($publicDiskPath && Storage::disk('public')->exists($publicDiskPath)) {
            Storage::disk('public')->delete($publicDiskPath);
        }
    }

    private function fileType(?string $path): string
    {
        return strtoupper($this->fileExtension((string) $path) ?: 'FILE');
    }

    private function fileExtension(string $path): string
    {
        return strtolower(pathinfo($path, PATHINFO_EXTENSION));
    }
}
