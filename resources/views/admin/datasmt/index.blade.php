@extends('partials.layouts.master3')

@section('title', 'Data SMT | SMT')
@section('sub-title', 'Data SMT ' )
@section('pagetitle', 'SMT')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/libs/@yaireo/tagify/tagify.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css"/>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card card-h-100">
            <div class="card-body">                
                <div class="row flex-grow-4">
                    <div class="col-md-3 grid-margin">
                        <select id="jeniscari" name="jeniscari" class="form-control form-control-sm select2" placeholder="">
                            <option value="semua" selected>Semua Jenis</option>
                            @foreach ($data_jenis as $data)
                                <option value="{{ $data->kd_jenis }}"
                                    {{ old('kd_jenis') == $data->kd_jenis ? 'selected' : '' }}>
                                    {{ $data->jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 grid-margin">
                        <select id="subjeniscari" name="subjeniscari" class="form-control form-control-sm select2" placeholder="">
                            <option value="semua" selected>Semua Sub jenis</option>
                            @foreach ($data_subjenis as $data)
                                <option value="{{ $data->kd_sub_jenis }}"
                                    {{ old('kd_sub_jenis') == $data->kd_sub_jenis ? 'selected' : '' }}>
                                    {{ $data->sub_jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 grid-margin">
                        <select id="kodecari" name="kodecari" class="form-control form-control-sm select2" placeholder="">
                            <option value="semua" selected>Semua SMT</option>
                            @foreach ($data_kodesmt as $data)
                                <option value="{{ $data->kode_smt }}"
                                    {{ old('kode_smt') == $data->kode_smt ? 'selected' : '' }}>
                                    {{ $data->nama_smt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 grid-margin">
                        <button id="filternya" class="btn btn-info btn-sm" style="min-width:80px;color:#fff;"><i class="ri-search-line me-1"></i>Filter Data</button>
                        @if(Auth::user()->role!="viewer")
                        <a class="add_row btn btn-primary btn-sm" href="javascript:void(0)" id="addrow"><i class="ri-add-line me-1"></i>Tambah Data</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <!-- <h6 class="card-title">Data Pegawai</h6> -->
                <div class="table-responsive">
                    <table id="tbl_list" class="table data-table-responsive table-hover align-middle table table-nowrap w-100 custom-table">
                        <thead>
                            <tr>
                                <th>Aksi</th>
                                <th>Dokumen</th>
                                <th>Jenis</th>
                                <th>Sub Jenis</th>
                                <th>Kode</th>
                                <th>nama SMT</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>                        
                </div>
            </div>
        </div>
    </div>
</div>

<div id="datatable-loader" style="display:none;position:fixed;top:25px;left:50%;transform:translateX(-50%);z-index:1055;">
    <div class="spinner-border spinner-border-sm text-primary"></div>
        <span class="ms-2">Loading data...</span>
    </div>
</div>  
     
<div class="modal" id="ModalForm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <h5 class="modal-title font-size-13" id="modelHeading"></h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="dataForm" name="dataForm" class="form-horizontal" enctype="multipart/form-data">
                <!-- <form action="{{ route('datasmt.store') }}" method="POST" id="dataForm" enctype="multipart/form-data"> -->
                    <input type="hidden" name="id" id="id">
                    <div class="form-group">
                        <label for="kd_jenis" class="form-label-custom text-muted fs-13">Jenis</label>
                        <div class="col-sm-12">
                            <select id="kd_jenis" name="kd_jenis" class="form-control form-control-sm select2" placeholder="" style="width:100%;">
                                <option value="">-- Pilih Jenis SMT --</option>
                                @foreach ($data_jenis as $data)
                                    <option value="{{ $data->kd_jenis }}"
                                        {{ old('kd_jenis') == $data->kd_jenis ? 'selected' : '' }}>
                                        {{ $data->jenis }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>        
                    <div class="form-group">
                        <label for="kd_sub_jenis" class="form-label-custom text-muted fs-13">Sub Jenis</label>
                        <div class="col-sm-12">
                            <select id="kd_sub_jenis" name="kd_sub_jenis" class="form-control form-control-sm select2" placeholder="" style="width:100%;">
                                <option value="">-- Pilih Sub Jenis --</option>
                            </select>
                        </div>
                    </div>        
                    <div class="form-group">
                        <label for="kode_smt" class="form-label-custom text-muted fs-13">Kode SMT</label>
                        <div class="col-sm-12">
                            <select id="kode_smt" name="kode_smt" class="form-control form-control-sm select2" placeholder="" style="width:100%;">
                                <option value="">-- Pilih Kode SMT --</option>
                            </select>
                        </div>
                    </div>        
                    <!-- <div class="form-group">
                        <label for="uraian" class="form-label-custom text-muted fs-13">Uraian</label>
                        <div class="col-sm-12">
                            <input type="text" autocomplete="off" class="form-control form-control-sm" id="uraian" name="uraian" value="">
                        </div>
                    </div>         -->
                    <div class="form-group">
                        <label for="dokumen" class="form-label-custom text-muted fs-13">Dokumen</label>
                        <div class="col-sm-12">
                            <input type="file" class="form-control form-control-sm" id="dokumen" name="dokumen" class="hidden" accept=".pdf,.doc,.docx,.xls,.xlsx">
                            <!-- <input type="file" id="dokumen" name="dokumen" class="hidden" accept=".pdf"> -->
                            <span class="text-danger" id="file-input-error"></span>
                        </div>
                    </div>        
                </form>
            </div>
            <div class="modal-footer">
                <!-- <button id="saveBtn" class="btn btn-xs btn-success" style="min-width:90px;color:#fff;"><i class="fa fa-save" style="margin-right:10px;"></i>Simpan</button>
                <button id="cancelBtn" class="btn btn-xs btn-secondary" style="min-width:90px;color:#fff;"><i class="fa fa-times-circle" style="margin-right:10px;"></i>Batal</button> -->
                <button type="button" id="saveBtn" class="btn btn-primary"><i class="ri-save-3-line me-1"></i>Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="ri-close-line me-1"></i>Cancel</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
$(function () {         
    $('#datatable-loader').show();
    $('.select2').select2({
        allowClear: true
    });     
    $('#ModalForm .select2').each(function() {  
        var $p1 = $(this).parent(); 
        $(this).select2({  
            dropdownParent: $p1
        });  
    }); 
    $('#ModalForm2 .select2').each(function() {  
        var $p1 = $(this).parent(); 
        $(this).select2({  
            dropdownParent: $p1
        });  
    }); 


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
        }
    });  

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });    
                    
    var table = $('#tbl_list').DataTable({
        initComplete: function() {    
            var api = this.api();
            $('#tbl_list_filter input').unbind();
            $('#tbl_list_filter input').bind('keyup', function(e) {
                // if(e.keyCode == 13) {
                    api.search(this.value).draw();
                // }
            });
        },
        language: {
            processing: "",
            paginate: {
                next: '<i class="ri-arrow-right-s-line"></i>',
                previous: '<i class="ri-arrow-left-s-line"></i>'
            }
        },
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('datasmt.index') }}",
            data: function (d) {
                d.jeniscari = $('#jeniscari').val(),
                d.subjeniscari = $('#subjeniscari').val(),
                d.kodecari = $('#kodecari').val(),
                d.search = $('#tbl_list_filter input').val()
            }
        },            
        columns: [
            {data: 'aksi', name:'aksi',width:'80px', orderable: false, searchable: false},
            {data: 'eviden', name:'eviden',width:'50px',className: 'dt-center', orderable: false, searchable: false},
            {data: 'jenis',name:'jenis',width:'80px',className: 'dt-center wrap'},
            {data: 'sub_jenis',name:'sub_jenis',width:'200px',className: 'dt-left wrap'},
            {data: 'kode_smt',name:'kode_smt',width:'100px',className: 'dt-center wrap'},
            {data: 'nama_smt',name:'nama_smt',width:'200px',className: 'dt-left wrap'},
            {data: 'uraiannya',name:'uraiannya',width:'140px',className: 'dt-left wrap'},
            {data: 'id',name:'id',width:'60px',className: 'text-left',visible:false},
        ],
        columnDefs: [
        {
            targets: [1], render: function (a, b, data, d) { 
                var a = '';
                if(data.dokumen!=="" && data.dokumen!==null && data.dokumen!==undefined){
                    if (data.dokumen.indexOf('public') === -1) {
                        var url = "https://next.nusadaya.net/app/smt/"+data.dokumen;
                    } else {
                        var url = "{{ asset('') }}"+data.dokumen.replace("public", "eviden");
                    }
                    var extension = data.dokumen.split('.').pop(); 
                    if(extension==="doc" || extension==="docx"){
                        var iconnya = "ri-file-word-line";
                    } else if(extension==="xls" || extension==="xlsx"){
                        var iconnya = "ri-file-excel-line";
                    } else {
                        var iconnya = "ri-file-pdf-2-line";
                    }
                    // a += '<a target="_blank" href="'+url+'" title="Dokumen"><i class="fa fa-file-pdf-o fa-3x"></i></a>';
                    a += '<a target="_blank" href="'+url+'" title="Dokumen"><i class="'+iconnya+' fs-20"></i></a>';
                }
                return a;
                // return data.dokumen;
            }  
        },
        {
            targets: [6], render: function (a, b, data, d) { 
                var a = '';
                if(data.uraian!=="" && data.uraian!==null && data.uraian!==undefined){
                    a += '<span>'+data.uraian+'</span>';
                }                    
                if(data.tgl_upload!=="" && data.tgl_upload!==null && data.tgl_upload!==undefined){
                    if(a!==""){
                        a += '<br/>';
                    }
                    a += '<span style="font-size:9px;color:blue;">Upload : '+data.tgl_upload+'</span>';
                }
                return a;
            }  
        },
        ],
        "ordering": false,
        "stateSave": true,
        "scrollX": true,
        "ScrollXInner": true,
        "autoWidth": false,
        "pagingType": 'simple_numbers'
    });

    table.on('preXhr.dt', function() {
        $('.dataTables_wrapper').addClass('loading');
        $('#datatable-loader').fadeIn(200);
    });
    table.on('xhr.dt', function() {
        $('.dataTables_wrapper').removeClass('loading');
        $('#datatable-loader').fadeOut(300);
    });

    $('#filternya').on("click", function() {
        table.draw(); 
    });         

    // $('#carinya').on("click", function() {
    //     $('#ModalFilter').modal('hide');
    //     // table.fnDraw(); 
    //     table.ajax.reload(null, false);            
    // });   

    $('.add_row').click(function () {
        $('#id').val('');
        $('#dataForm').trigger("reset");
        $('#modelHeading').html("Input Data SMT");
        $('#ModalForm').modal('show');
        $("#kd_jenis").val('').trigger('change');
        $("#kd_sub_jenis").val('').trigger('change');
        $("#kode_smt").val('').trigger('change');
    });        
    
    $('body').on('click', '.edit_row', function () {
        var id = $(this).data('id');
        $.get("{{ route('datasmt.index') }}" +'/' + id +'/edit', function (result) {
            $('#modelHeading').html("Edit Data SMT");
            $('#ModalForm').modal('show');
            $('#id').val(result.data.id);
            $('#kd_jenis').val(result.data.kd_jenis).trigger('change');
            // $('#uraian').val(result.data.uraian);
            $("#kd_sub_jenis").html('');
            $.ajax({
                url: "{{route('datasmt.fetch-subjenis-datasmt')}}",
                type: "POST",
                data: {
                    jeniscari: result.data.kd_jenis,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (result2) {
                    // alert(result.data.kd_sub_jenis);
                    $.each(result2.filter_subjenis, function (key, value) {
                        if(value.kd_sub_jenis===result.data.kd_sub_jenis){
                            $("#kd_sub_jenis").append('<option value="' + value.kd_sub_jenis + '" selected>' + value.sub_jenis + '</option>');
                        } else {
                            $("#kd_sub_jenis").append('<option value="' + value.kd_sub_jenis + '">' + value.sub_jenis + '</option>');
                        }
                    });
                }
            });

            // var subjeniscari = 'semua';
            $("#kode_smt").html('');
            $.ajax({
                url: "{{route('datasmt.fetch-kode-datasmt')}}",
                type: "POST",
                data: {
                    jeniscari: result.data.kd_jenis,
                    subjeniscari: result.data.kd_sub_jenis,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (result2) {                    
                    // $("#kode_smt").append('<option value="semua" selected>SEMUA</option>');
                    $.each(result2.filter_kodesmt, function (key, value) {
                        if(value.kode_smt===result.data.kode_smt){
                            $("#kode_smt").append('<option value="' + value.kode_smt + '" selected>' + value.kode_smt + ' | ' + value.nama_smt + '</option>');
                        } else {
                            $("#kode_smt").append('<option value="' + value.kode_smt + '">' + value.kode_smt + ' | ' + value.nama_smt + '</option>');
                        }
                    });
                }
            });
        })
    }); 
    
    $('#saveBtn').on("click", function(e) {
        e.preventDefault();
        let $btn = $(this);
        if ($btn.data('loading')) return;
        $btn.data('loading', true).prop('disabled', true);
        $btn.data('orig-html', $btn.html());
        var text = $btn.find('.btn-text').text() || $btn.text().trim();
        var spinner = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>';
        $btn.html(spinner + '<span class="btn-text">' + text + '</span>');
        var formElement = document.getElementById('dataForm');
        var formData = new FormData(formElement);            
        $.ajax({
            // data: $('#dataForm').serialize(),
            data: formData,
            url: "{{ route('datasmt.store') }}",
            type: "POST",
            // contentType: false,
            // dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,                
            success: function (data) { 
                $btn.html($btn.data('orig-html'));
                $btn.prop('disabled', false).data('loading', false);
                if (data.status) {                        
                    Swal.fire('Sukses','Sukses simpan data.', 'success').then(() => {
                        $('#dataForm').trigger("reset");
                        $('#ModalForm').modal('hide');
                        table.ajax.reload();
                    });
                } else {
                    Swal.fire('Error', 'Gagal simpan data.'+data.message, 'error');
                }
            },
            error: function (data) {
                // console.log('Error:', data);
                Swal.fire('Error', 'Gagal simpan data. '+data.message, 'error');
            }
        });                 
    });
    
    $('#cancelBtn').on("click", function(e) {
        e.preventDefault();
        $('#dataForm').trigger("reset");
        $('#ModalForm').modal('hide');
    });

    $('body').on('click', '.delete_row', function () {
        var id = $(this).data("id");
        event.preventDefault();
        Swal.fire({
            title: 'Anda yakin akan menghapus data ini?',
            text: "Data yang sudah terhapus tidak dapat dikembalikan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                confirmButton: 'btn btn-danger',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                let $btn = $(this);
                if ($btn.data('loading')) return;
                $btn.data('loading', true).prop('disabled', true);
                $btn.data('orig-html', $btn.html());
                // var text = $btn.find('.btn-text').text() || $btn.text().trim();
                var spinner = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>';
                // $btn.html(spinner + '<span class="btn-text">' + text + '</span>');
                $btn.html(spinner);
                $.ajax({
                    type: "DELETE",
                    url: "/datasmt/" + id,
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        Swal.fire('Sukses', data.message, 'success')
                            .then(() => table.ajax.reload());
                    },
                    error: function () {
                        Swal.fire('Error', 'Gagal hapus data.', 'error');
                    }
                });
            }
        });
    });
});
</script>   
<script>
    $('#jeniscari').on('change', function () {
        var jeniscari = this.value;
        // var jeniscari = $("#jeniscari").val();
        // alert(kd_region);
        $("#subjeniscari").html('');
        $.ajax({
            url: "{{route('datasmt.fetch-subjenis-datasmt')}}",
            type: "POST",
            data: {
                jeniscari: jeniscari,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                $("#subjeniscari").append('<option value="semua" selected>Semua Sub Jenis</option>');
                $.each(result.filter_subjenis, function (key, value) {
                    $("#subjeniscari").append('<option value="' + value.kd_sub_jenis + '">' + value.sub_jenis + '</option>');
                });
            }
        });

        var subjeniscari = 'semua';
        $("#kodecari").html('');
        $.ajax({
            url: "{{route('datasmt.fetch-kode-datasmt')}}",
            type: "POST",
            data: {
                jeniscari: jeniscari,
                subjeniscari: subjeniscari,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                $("#kodecari").append('<option value="semua" selected>Semua SMT</option>');
                $.each(result.filter_kodesmt, function (key, value) {
                    $("#kodecari").append('<option value="' + value.kode_smt + '">' + value.nama_smt + '</option>');
                });
            }
        });
    });

    $('#subjeniscari').on('change', function () {
        var jeniscari = $("#jeniscari").val();
        // var subjeniscari = $("#subjeniscari").val();
        var subjeniscari = this.value;
        // alert(jeniscari+" "+subjeniscari);
        $("#kodecari").html('');
        $.ajax({
            url: "{{route('datasmt.fetch-kode-datasmt')}}",
            type: "POST",
            data: {
                jeniscari: jeniscari,
                subjeniscari: subjeniscari,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                $("#kodecari").append('<option value="semua" selected>Semua SMT</option>');
                $.each(result.filter_kodesmt, function (key, value) {
                    $("#kodecari").append('<option value="' + value.kode_smt + '">' + value.nama_smt + '</option>');
                });
            }
        });
    });

    $('#kd_jenis').on('select2:select', function () {
        var jeniscari = this.value;
        // alert(kd_region);
        $("#kd_sub_jenis").html('');
        $.ajax({
            url: "{{route('datasmt.fetch-subjenis-datasmt')}}",
            type: "POST",
            data: {
                jeniscari: jeniscari,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                $.each(result.filter_subjenis, function (key, value) {
                    $("#kd_sub_jenis").append('<option value="' + value.kd_sub_jenis + '">' + value.sub_jenis + '</option>');
                });
            }
        });

        var subjeniscari = 'semua';
        $("#kode_smt").html('');
        $.ajax({
            url: "{{route('datasmt.fetch-kode-datasmt')}}",
            type: "POST",
            data: {
                jeniscari: jeniscari,
                subjeniscari: subjeniscari,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                // $("#kode_smt").append('<option value="semua" selected>SEMUA</option>');
                $.each(result.filter_kodesmt, function (key, value) {
                    $("#kode_smt").append('<option value="' + value.kode_smt + '">' + value.nama_smt + '</option>');
                });
            }
        });

    });

    $('#kd_sub_jenis').on('select2:select', function () {
        var jeniscari = $("#kd_jenis").val();
        var subjeniscari = this.value;
        // alert(jeniscari+" "+subjeniscari);
        $("#kode_smt").html('');
        $.ajax({
            url: "{{route('datasmt.fetch-kode-datasmt')}}",
            type: "POST",
            data: {
                jeniscari: jeniscari,
                subjeniscari: subjeniscari,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                // $("#kode_smt").append('<option value="semua" selected>Semua SMT</option>');
                $.each(result.filter_kodesmt, function (key, value) {
                    $("#kode_smt").append('<option value="' + value.kode_smt + '">' + value.kode_smt+' | '+value.nama_smt + '</option>');
                });
            }
        });
    });
</script>

@endpush
@section('js')
    <!-- Datatable js -->
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/locales/bootstrap-datepicker.id.min.js"></script>
    <script>
    $(function () {
        // 🌐 Global default options for all Bootstrap datepickers
        $.fn.datepicker.defaults.format = 'yyyy-mm-dd';
        $.fn.datepicker.defaults.autoclose = true;
        $.fn.datepicker.defaults.todayHighlight = true;
        $.fn.datepicker.defaults.language = 'id'; // optional
        $.fn.datepicker.defaults.orientation = "bottom auto";

        // 🧠 Universal initializer for ALL datepickers
        $(document).on('focus', '.datepicker', function () {
            const $this = $(this);

            // Prevent duplicate initialization
            if ($this.data('datepicker')) return;

            // If inside a modal, use the modal body as container
            const modalParent = $this.closest('.modal');
            const container = modalParent.length ? modalParent : 'body';

            // Initialize the datepicker with container auto-detection
            $this.datepicker({
            container: container
            });
        });

        $('#blthcari').datepicker({
            autoclose: true,
            format: 'yyyy-mm',
            formatSubmit: 'yyyy-mm'
        });
    });
</script>
<script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection

