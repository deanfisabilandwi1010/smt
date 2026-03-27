@extends('partials.layouts.master3')

@section('title', 'Sub Jenis | SMT')
@section('sub-title', 'Sub Jenis SMT ' )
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
                                <th>Jenis</th>
                                <th>Sub Jenis</th>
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
                <form id="dataForm" name="dataForm" class="form-horizontal">
                    <input type="hidden" name="id" id="id">
                    <input type="hidden" name="kd_sub_jenis" id="kd_sub_jenis">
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
                        <label for="sub_jenis" class="form-label-custom text-muted fs-13">Sub Jenis</label>
                        <div class="col-sm-12">
                            <input type="text" autocomplete="off" class="form-control form-control-sm" id="sub_jenis" name="sub_jenis" value="" required="">
                        </div>
                    </div>        
                </form>
            </div>
            <div class="modal-footer">
                <!-- <button type="submit" id="saveBtn" class="btn btn-xs btn-success" style="min-width:90px;color:#fff;"><i class="fa fa-save" style="margin-right:10px;"></i>Simpan</button>
                <button type="submit" id="cancelBtn" class="btn btn-xs btn-secondary" style="min-width:90px;color:#fff;"><i class="fa fa-times-circle" style="margin-right:10px;"></i>Batal</button> -->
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
            url: "{{ route('subjenis.index') }}",
            data: function (d) {
                d.jeniscari = $('#jeniscari').val(),
                d.search = $('#tbl_list_filter input').val()
            }
        },            
        columns: [
            {data: 'aksi', name:'aksi',width:'80px', orderable: false, searchable: false},
            {data: 'jenis',name:'jenis',width:'100px',className: 'dt-left'},
            {data: 'sub_jenis',name:'sub_jenis',className: 'dt-left'},
            {data: 'id',name:'id',width:'60px',className: 'text-left',visible:false},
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
        $('#kd_sub_jenis').val('');
        $('#dataForm').trigger("reset");
        $('#modelHeading').html("Input Sub Jenis SMT");
        $('#ModalForm').modal('show');
        $("#kd_jenis").val("").trigger('change');
    });        
    
    $('body').on('click', '.edit_row', function () {
        var id = $(this).data('id');
        $.get("{{ route('subjenis.index') }}" +'/' + id +'/edit', function (result) {
            $('#modelHeading').html("Edit Sub Jenis SMT");
            $('#ModalForm').modal('show');
            $('#id').val(result.data.id);
            $('#kd_jenis').val(result.data.kd_jenis).trigger('change');
            $('#kd_sub_jenis').val(result.data.kd_sub_jenis);
            $('#sub_jenis').val(result.data.sub_jenis);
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
        var datanya = $('#dataForm').serialize();
        $.ajax({
            data: $('#dataForm').serialize(),
            url: "{{ route('subjenis.store') }}",
            type: "POST",
            dataType: 'json',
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
                    url: "/subjenis/" + id,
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

