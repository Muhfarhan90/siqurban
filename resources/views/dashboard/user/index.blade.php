@extends('dashboard.master.app')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data User</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">User</a></li>
                        <li class="breadcrumb-item"><a href="#">Data</a></li>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Data User</h4>
                    <a href="{{route('user.create')}}" class="btn btn-primary" title="Tambah"> <i class="fa fa-plus-circle"></i> Tambah</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Level</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<div class="modal fade" id="modal-form-filter">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Filter Data</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @foreach ($filters as $index => $filter)
                    <input type="hidden" name="filters[{{ $index }}]" value="{{ $filter->column }}">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">
                            {{ $filter->label }}
                        </label>
                        <div class="col-md-9 input-group">
                            @if ($filter->type == 'date')
                                <input type="{{ $filter->type }}" name="{{ $filter->column }}" id="{{ $filter->column }}" class="form-control select2">
                            @else
                                <select id="{{ $filter->column }}" name="{{ $filter->column }}" class="form-control select2">
                                    <option value="">Pilih semua</option>
                                    @foreach ($filter->data as $data)
                                        @if ($filter->type == 'array')
                                            <option value="{{ $data }}">{{ $data }}</option>
                                        @else
                                            <option value="{{ $data->id }}">{{ $data->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="modal-footer justify-content-between">
                <div class="text-right">
                    <button id="btn_reset" type="button" class="btn btn-sm btn-danger" onclick="resetFilter({{json_encode($filters)}})" data-bs-dismiss="modal">
                        <i class="fa fa-fw fa-redo"></i>
                        Reset
                    </button>
                    <button id="btn_submit" type="button" class="btn btn-sm btn-primary" onclick="submitFilter()" data-bs-dismiss="modal">
                        <i class="fa fa-fw fa-filter"></i>
                        Filter
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
    
@endsection


@section('js')
<script src="{{ asset('assets/vendors/datatables/jquery.datatables.min.js') }}"></script>
<script src="{{ asset('assets/vendors/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/vendors/datatables/datatables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/vendors/datatables/datatables.buttons.print.min.js') }}"></script>
<script src="{{ asset('assets/vendors/datatables/datatables.buttons.colvis.min.js') }}"></script>
<script src="{{ asset('assets/vendors/datatables/datatables.buttons.html5.min.js') }}"></script>
<script src="{{ asset('assets/vendors/datatables/datatables.buttons.jszip.min.js') }}"></script>
<script src="{{ asset('helpers/js/serversidedatatables.js') }}"></script>
<script>
    
    function deleteConfirm(id){
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda tidak bisa mengembalikan ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus Data'
                }).then((result) => {
                if (result.isConfirmed) {
                    url = "{{route('user.delete',':id')}}";
                    url = url.replace(":id",id);
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: {
                            _token: '{{csrf_token()}}',
                            _method:'put'
                        },
                        success: function (response) {
                            if(response.success){
                                Swal.fire(
                                    'Deleted!',
                                    response.message,
                                    'success'
                                );
                            }else{
                                Swal.fire(
                                    'Fail',
                                    response.message,
                                    'error'
                                );
                            }    
                        }
                    });
                    
                }
            })
        }
</script>
<script>
    var url = "{{ route('user.datatable') }}";
    var filters = @JSON($filters);
    var datatable = new Datatable({
        title: "User",
        csrf: "{{ csrf_token() }}",
        url: url,
        columns: [
            {
                title: 'No.',
                data: 'id',
                className: 'column_number',
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                title: 'Nama',
                data: 'name',
                className: 'column_name'
            },
            {
                title: 'Username',
                data: 'username',
                className: 'column_username'
            },
            
            {
                title: 'Level',
                data: 'role',
                className: 'column_level',
                render: function (data, type, row, meta) {
                    return data.name;
                }
            },
            {
                title: 'Aksi',
                data: 'id',
                className: 'column_action',
                render: function ( data, type, row, meta ) {
                    var html = "<div class='d-flex'>";

                    if ("{{ Auth::user()->can('Edit User') }}") {
                        var urledit = "{{ route('user.edit', ':id') }}";
                        urledit = urledit.replace(':id', data);
                        html += '<a href="' + urledit + '" class="btn btn-sm bg-gradient btn-primary me-2" title="Ubah"><i class="fa fa-pencil align-bottom me-1"></i>Ubah</a>';
                    }
                    if ("{{ Auth::user()->can('Delete User') }}") {
                        var urldelete = "{{ route('user.destroy', ':id') }}";
                        urldelete = urldelete.replace(':id', data);
                        html += '<form method="post" action="' + urldelete + '" class="mb-0">@csrf @method("delete") <button class="btn btn-sm bg-gradient btn-danger" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')" title="Hapus"><i class="fa fa-trash"></i>Hapus</button></form>';
                    }
                    html += '</div>';
                    return html;
                }
            },
        ],
        buttons: "filters",
    });
</script>
    
@endsection