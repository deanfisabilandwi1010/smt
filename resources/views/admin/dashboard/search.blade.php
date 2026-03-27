@extends('layouts.app')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">
                        <i class="mdi mdi-magnify"></i> Hasil Pencarian: "{{ $keyword }}"
                    </h4>
                    <a href="{{ route('admin.smt.index') }}" class="btn btn-primary">
                        <i class="mdi mdi-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @if($results->count() > 0)
                            <div class="alert alert-info">
                                Ditemukan <strong>{{ $results->total() }}</strong> hasil pencarian
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-primary">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="10%">Kode Jenis</th>
                                            <th width="15%">Jenis SMT</th>
                                            <th width="10%">Kode Sub</th>
                                            <th width="20%">Sub Jenis</th>
                                            <th width="15%">Kode SMT</th>
                                            <th>Uraian</th>
                                            <th width="10%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($results as $key => $data)
                                            <tr>
                                                <td class="text-center">{{ $results->firstItem() + $key }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary">{{ $data->kd_jenis }}</span>
                                                </td>
                                                <td>{{ $data->subJenis?->jenis?->jenis ?? '-' }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-info">{{ $data->kd_sub_jenis }}</span>
                                                </td>
                                                <td>{{ $data->subJenis?->sub_jenis ?? '-' }}</td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $data->kode_smt }}</span>
                                                </td>
                                                <td>{{ $data->uraian }}</td>
                                                <td class="text-center">
                                                    @if($data->dokumen && $data->dokumen_url)
                                                        <a href="{{ $data->dokumen_url }}" target="_blank" 
                                                           class="btn btn-sm btn-primary" title="Lihat">
                                                            <i class="mdi mdi-eye"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="mt-3">
                                {{ $results->links() }}
                            </div>
                        @else
                            <div class="alert alert-warning text-center">
                                <i class="mdi mdi-emoticon-sad-outline fs-3"></i>
                                <p class="mb-0">Tidak ada data yang cocok dengan kata kunci "{{ $keyword }}"</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection