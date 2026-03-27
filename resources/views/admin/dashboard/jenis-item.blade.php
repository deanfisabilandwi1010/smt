@php
    $jenisId = 'jenis-' . $jenis->kd_jenis;
    $hasSubJenis = $jenis->subJenis->isNotEmpty();
@endphp

<div class="accordion-item border-bottom">
    <h2 class="accordion-header" id="heading{{ $index }}">
        <button 
            class="accordion-button accordion-button-custom {{ $index > 0 ? 'collapsed' : '' }}" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#collapse{{ $index }}" 
            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
            aria-controls="collapse{{ $index }}"
        >
            <div class="d-flex align-items-center w-100">
                <div class="me-3">
                    <span class="badge bg-primary rounded-pill">{{ $jenis->kd_jenis }}</span>
                </div>
                <div class="flex-grow-1">
                    <strong>{{ $jenis->jenis }}</strong>
                    @if($hasSubJenis)
                        <span class="badge bg-success ms-2">{{ $jenis->subJenis->count() }} Sub Jenis</span>
                    @endif
                </div>
                <div class="text-muted small">
                    <i class="mdi mdi-chevron-down ms-1"></i>
                </div>
            </div>
        </button>
    </h2>
    
    <div 
        id="collapse{{ $index }}" 
        class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
        aria-labelledby="heading{{ $index }}" 
        data-bs-parent="#jenisSmtAccordion"
    >
        <div class="accordion-body p-0">
            @if($hasSubJenis)
                <div class="accordion" id="subJenisAccordion{{ $index }}">
                    @foreach($jenis->subJenis as $subIndex => $subJenis)
                        @include('admin.dashboard.sub-jenis-item', [
                            'subJenis' => $subJenis,
                            'jenisIndex' => $index,
                            'subIndex' => $subIndex
                        ])
                    @endforeach
                </div>
            @else
                <div class="p-3 text-center text-muted">
                    <i class="mdi mdi-emoticon-sad-outline fs-2"></i>
                    <p class="mb-0">Tidak ada sub jenis untuk {{ $jenis->jenis }}</p>
                </div>
            @endif
        </div>
    </div>
</div>