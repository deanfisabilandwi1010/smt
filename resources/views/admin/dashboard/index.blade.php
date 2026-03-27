@extends('partials.layouts.master3')

@section('title', 'Dashboard | SMT')
@section('sub-title', 'Dashboard')
@section('pagetitle', 'Main')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/libs/@yaireo/tagify/tagify.css') }}">
<link rel="stylesheet" href="{{ asset('assets/libs/air-datepicker/air-datepicker.css') }}">
@endsection

@section('content')
    <div id="datatable-loader" style="display:none;position:fixed;top:25px;left:50%;transform:translateX(-50%);z-index:1055;">
        <div class="spinner-border spinner-border-sm text-primary"></div>
        <span class="ms-2">Loading data...</span>
    </div>

    <div class="project-dashboard">
        <div class="row">
            @php 
            $i=1;
            @endphp
            @foreach ($datajenis as $row)
            @php 
            if($i==1){
                $bordernya = "border-primary";
                $warnanya = "text-primary";
                $iconnya = "ri-folder-2-line";
            } else if($i==2){
                $bordernya = "border-success";
                $warnanya = "text-success";
                $iconnya = "ri-folder-4-line";
            } else if($i==3){
                $bordernya = "border-warning";
                $warnanya = "text-warning";
                $iconnya = "ri-folders-line";
            } else if($i==4){
                $bordernya = "border-info";
                $warnanya = "text-info";
                $iconnya = "ri-folder-3-line";
            } else {
                $bordernya = "border-secondary";
                $warnanya = "text-secondary";
                $iconnya = "ri-folder-3-line";
            }
            @endphp
            <div class="{{ $classnya }} project-stat">
                <div class="card card-hover card-h-100 overflow-hidden {{ $bordernya }} border-3 border-bottom">
                    <div class="card-body p-4 d-flex align-items-start gap-3 h-100">
                        <div class="flex-fill h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="mb-1">{{ $row->jenis }}</h6>
                                <h3 class="fw-semibold mb-0">{{ $row->jumlah_jenis ?? 0 }}</h3>
                            </div>
                        </div>
                        <div>
                            <i class="{{ $iconnya }} display-6 fw-medium {{ $warnanya }} opacity-70"></i>
                        </div>
                    </div>
                </div>
            </div>
            @php 
            $i++;
            @endphp
            @endforeach
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('dashboard') }}" method="GET" class="row g-3"> {{-- DIPERBAIKI: route name --}}
                            <div class="col-md-4">
                                <label class="form-label">Filter Jenis SMT</label>
                                <select name="jenis" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- Semua Jenis --</option>
                                    @foreach($allJenis as $jenis)
                                        <option value="{{ $jenis->kd_jenis }}" {{ request('jenis') == $jenis->kd_jenis ? 'selected' : '' }}>
                                            {{ $jenis->kd_jenis }} - {{ $jenis->jenis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Filter Sub Jenis</label>
                                <select name="sub_jenis" class="form-select" onchange="this.form.submit()">
                                    <option value="">-- Semua Sub Jenis --</option>
                                    @foreach($allSubJenis as $sub)
                                        <option value="{{ $sub->kd_sub_jenis }}" {{ request('sub_jenis') == $sub->kd_sub_jenis ? 'selected' : '' }}>
                                            {{ $sub->kd_sub_jenis }} - {{ $sub->sub_jenis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2"> {{-- DIPERBAIKI: route name --}}
                                    <i class="ri-refresh-line"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header justify-content-between d-flex align-items-center">
                        <h4 class="card-title mb-0">Struktur Data SMT</h4>
                        <span class="badge bg-info">
                            {{ $jenisSmtList->count() }} Jenis • 
                            {{ $jenisSmtList->sum(fn($j) => $j->subJenis->count()) }} Sub Jenis •
                            {{ $jenisSmtList->sum(fn($j) => $j->subJenis->sum(fn($s) => $s->dataSmt->count())) }} Data
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="jenisSmtAccordion">
                            @forelse($jenisSmtList as $index => $jenis)
                                @include('admin.dashboard.jenis-item', [
                                    'jenis' => $jenis,
                                    'index' => $index
                                ])
                            @empty
                                <div class="alert alert-info text-center">
                                    <i class="ri-information-line fs-3"></i>
                                    <p class="mb-0">Tidak ada data SMT yang ditemukan</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .chart-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .chart-card {
            flex: 1 1 45%;
            min-width: 350px;
            background: #fff;
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .chart-card h3 {
            text-align: center;
            margin-bottom: 8px;
        }
    </style>
@endsection

@push('styles')
<style>
    .accordion-button-custom {
        background-color: #f8f9fa;
        border-left: 4px solid #3b7ddd;
        font-weight: 600;
        color: #495057;
    }
    .accordion-button-custom:hover {
        background-color: #e9ecef;
    }
    .sub-jenis-header {
        background-color: #e3f2fd;
        border-left: 4px solid #42a5f5;
    }
    .data-item-row:hover {
        background-color: #f8f9fa;
    }
    .kode-badge {
        font-family: 'Courier New', monospace;
        font-size: 0.85rem;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisCount = {{ $jenisSmtList->count() }};
    if (jenisCount === 1) {
        const firstCollapse = document.querySelector('#jenisSmtAccordion .accordion-collapse');
        if (firstCollapse) {
            const bsCollapse = new bootstrap.Collapse(firstCollapse, { show: true });
        }
    }
});
</script>
@endpush

@section('js')
<script>
(function () {
    const html = document.documentElement;
    html.setAttribute('data-layout', 'vertical');
    html.setAttribute('data-sidebar-size', 'sm');
    html.setAttribute('data-sidebar-visibility', 'collapsed');
    localStorage.setItem('sidebar-size', 'sm');
})();
</script>

<script type="module" src="{{ asset('assets/js/pages/countup.init.js') }}"></script>
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection