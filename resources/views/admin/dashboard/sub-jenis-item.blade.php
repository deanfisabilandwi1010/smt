@php
    $subId = 'sub-' . $subJenis->kd_jenis . '-' . $subJenis->kd_sub_jenis;
    $hasData = $subJenis->dataSmt->isNotEmpty();
@endphp

<div class="accordion-item border-0 border-top">
    <h2 class="accordion-header" id="subHeading{{ $jenisIndex }}{{ $subIndex }}">
        <button 
            class="accordion-button sub-jenis-header {{ $subIndex > 0 ? 'collapsed' : '' }} py-2" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#subCollapse{{ $jenisIndex }}{{ $subIndex }}" 
            aria-expanded="{{ $subIndex === 0 && $jenisIndex === 0 ? 'true' : 'false' }}" 
            aria-controls="subCollapse{{ $jenisIndex }}{{ $subIndex }}"
        >
            <div class="d-flex align-items-center w-100">
                <div class="me-3">
                    <span class="badge bg-info">{{ $subJenis->kd_sub_jenis }}</span>
                </div>
                <div class="flex-grow-1">
                    <strong>{{ $subJenis->sub_jenis }}</strong>
                    @if($subJenis->kode)
                        <span class="badge bg-light text-dark ms-2">{{ $subJenis->kode }}</span>
                    @endif
                    @if($hasData)
                        <span class="badge bg-warning ms-2">{{ $subJenis->dataSmt->count() }} Data</span>
                    @endif
                </div>
                <div class="text-muted small">
                    <i class="mdi mdi-chevron-down ms-1"></i>
                </div>
            </div>
        </button>
    </h2>
    
    <div 
        id="subCollapse{{ $jenisIndex }}{{ $subIndex }}" 
        class="accordion-collapse collapse {{ ($subIndex === 0 && $jenisIndex === 0) ? 'show' : '' }}" 
        aria-labelledby="subHeading{{ $jenisIndex }}{{ $subIndex }}" 
        data-bs-parent="#subJenisAccordion{{ $jenisIndex }}"
    >
        <div class="accordion-body p-0">
            @if($hasData)
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="10%" class="text-center">Kode SMT</th>
                                <th width="50%">Uraian</th>
                                <th width="15%" class="text-center">Dokumen</th>
                                <th width="15%" class="text-center">Tgl Upload</th>
                                <th width="10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subJenis->dataSmt as $data)
                                <tr class="data-item-row">
                                    <td class="text-center align-middle">
                                        <span class="badge bg-secondary kode-badge">{{ $data->kode_smt }}</span>
                                    </td>
                                    <td class="align-middle">{{ $data->uraian }}</td>
                                    <td class="text-center align-middle">
                                        @if($data->dokumen)
                                            <span class="badge bg-success">
                                                <i class="ri-file-pdf-2-line"></i> Ada
                                            </span>
                                        @else
                                            <span class="badge bg-light text-dark">
                                                Tidak Ada
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <small class="text-muted">{{ $data->formatted_date }}</small>
                                    </td>
                                    <td class="text-center align-middle">
                                        @if($data->dokumen && $data->dokumen_url)
                                        @endif
                                        @if($data->dokumen)
                                            @php 
                                            $dokumennya = str_replace('public','eviden',$data->dokumen);
                                            @endphp
                                            <!-- <a href="{{ $dokumennya }}" 
                                               target="_blank" 
                                               class="btn btn-sm btn-primary"
                                               title="Lihat Dokumen">
                                                <i class="ri-eye-line"></i>
                                            </a> -->
                                            <a href="{{ route('dashboard.download', $data->id) }}" 
                                               class="btn btn-sm btn-success"
                                               title="Download Dokumen">
                                                <i class="ri-download-2-line"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-3 text-center text-muted">
                    <i class="mdi mdi-file-remove-outline fs-2"></i>
                    <p class="mb-0">Tidak ada data untuk sub jenis ini</p>
                </div>
            @endif
        </div>
    </div>
</div>