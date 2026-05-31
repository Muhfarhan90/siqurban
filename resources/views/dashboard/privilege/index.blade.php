@extends('dashboard.master.app')

@section('content')

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Privilege</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Privilege</a></li>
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
                    <h4 class="card-title">Data Privilege</h4>
                    <a href="{{route('privilege.create')}}" class="btn btn-primary" title="Tambah"> <i class="fa fa-plus-circle"></i> Tambah</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatable" class="table table-bordered table-hover">
                        <thead class="bg-main">
                            <tr>
                                <th>No.</th>
                                <th>Nama Privilege</th>
                                <th>Isi Privilege</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>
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
        url = "{{route('privilege.destroy',':id')}}";
        url = url.replace(':id',id);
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
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: {
                            id,
                            _token: "{{csrf_token()}}",
                            _method:"delete"
                        },
                        success: function (response) {
                            if(response.success){
                                Swal.fire({
                                    position: 'center',
                                    icon: 'success',
                                    title: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                setTimeout(() => {
                                    location.reload();
                                }, 1750);
                            }else{
                                Swal.fire({
                                    position: 'center',
                                    icon: 'error',
                                    title: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                setTimeout(() => {
                                    location.reload();
                                }, 1750);
                            }
                        }
                    });
                }
            })
        }

        
</script>
<script>
    var url = "{{ route('privilege.datatable') }}";
    var datatable = new Datatable({
        title: "Privilege",
        csrf: "{{ csrf_token() }}",
        url: url,
        columnDefs: [
            { targets: [2], orderable: false }
        ],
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
                title: 'Nama Privilege',
                data: 'name',
                className: 'column_name'
            },
            {
                title: 'Isi Privilege',
                data: 'privilege',
                className: 'column_privilege',
                render: function ( data, type, row, meta ) {
                    var html = "";
                    data.forEach(function(element, index) {
                        html += element.name;
                        if (index+1 != row.privilege.length) {
                            html += ", ";
                        }
                    });
                    return html;
                }
            },
            {
                title: 'Aksi',
                data: 'id',
                className: 'column_action',
                render: function ( data, type, row, meta ) {
                    var html = "<div class='d-flex'>";

                    if ("{{ Auth::user()->can('Edit Privilege') }}") {
                        var urledit = "{{ route('privilege.edit', ':param') }}";
                        urledit = urledit.replace(':param', data);
                        html += '<a href=' + urledit + ' class="btn btn-sm btn-circle btn-primary m-1" title="Ubah"><i class="fa fa-pencil"></i></a>'
                    }
                    if ("{{ Auth::user()->can('Delete Privilege') }}") {
                        var urldelete = "{{ route('privilege.destroy', ':param') }}";
                        urldelete = urldelete.replace(':param', data);
                        html += '<form method="post" action="' + urldelete + '" class="mb-0">@csrf @method("delete") <button class="btn btn-sm btn-circle btn-danger m-1" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')" title="Hapus"><i class="fa fa-trash"></i></button></form>';
                    }
                    html += '</div>';
                    return html;
                }
            },
        ],
        buttons: "default",
    });
</script>
    
@endsection