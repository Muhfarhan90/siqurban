@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Data Grup Warga</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Data Grup Warga</a></li>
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
                        <h4 class="card-title">Data Grup Warga</h4>
                        <div class="btn-group">
                            <a href="{{ route('citizengroup.create') }}" class="btn btn-primary" title="Tambah"> <i
                                    class="fa fa-plus-circle"></i> Tambah</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="datatable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama PJ</th>
                                    <th>RT</th>
                                    <th>RW</th>
                                    <th>Kelurahan</th>
                                    <th>Jumlah</th>
                                    <th>Aksi</th>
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
                    <button type="button" class="close" data-bs-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @foreach ($filters as $index => $filter)
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">
                                {{ $filter->label }}
                            </label>
                            <div class="col-md-9 input-group">
                                <select id="{{ $filter->column }}" name="{{ $filter->column }}" class="form-control">
                                    <option value="">Pilih semua</option>
                                    @foreach ($filter->data as $data)
                                        @if ($filter->type == 'array')
                                            <option value="{{ $data }}">{{ $data }}</option>
                                        @else
                                            <option value="{{ $data->id }}">{{ $data->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="modal-footer justify-content-between">
                    <div class="text-right">
                        <button id="btn_reset" type="button" class="btn btn-sm btn-danger"
                            onclick="resetFilter({{ json_encode($filters) }})" data-bs-dismiss="modal">
                            <i class="fa fa-fw fa-redo"></i>
                            Reset
                        </button>
                        <button id="btn_submit" type="button" class="btn btn-sm btn-main" onclick="submitFilter()"
                            data-bs-dismiss="modal">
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
        var url = "{{ route('citizengroup.datatable') }}";
        var datatable = new Datatable({
            title: "Data Grup Warga",
            csrf: "{{ csrf_token() }}",
            url: url,
            columns: [{
                    title: 'No.',
                    data: 'id',
                    className: 'column_number text-center',
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    title: 'Nama PJ',
                    data: 'pjname',
                    className: 'column_pjname'
                },
                {
                    title: 'RT',
                    data: 'rt',
                    className: 'column_rt'
                },
                {
                    title: 'RW',
                    data: 'rw',
                    className: 'column_rw'
                },
                {
                    title: 'Kelurahan',
                    data: 'vilage',
                    className: 'column_vilage'
                },
                {
                    title: 'Jumlah',
                    data: 'total',
                    className: 'column_total'
                },
                {
                    title: 'Tindakan',
                    data: 'id',
                    className: 'column_action td_action',
                    render: function(data, type, row, meta) {
                        var html = "<div class='d-flex'>";
                        var urlprint = "{{ route('citizengroup.showdatawarga', ':id') }}";
                        urlprint = urlprint.replace(':id', data);
                        html += `
                             <a href="` + urlprint + `" target="_blank" class="btn btn-primary" title="Print" style="margin-right:6px"> Cetak</a>   
                            `;
                        var urledit = "{{ route('citizengroup.edit', ':id') }}";
                        urledit = urledit.replace(':id', data);
                        html += `
                                <a href="` + urledit + `" class="btn btn-sm bg-gradient btn-primary me-2" title="Ubah">
                                    <i class="fa fa-pencil align-bottom me-1"></i>
                                    Ubah
                                </a>`;
                        var urldestroy = "{{ route('citizengroup.destroy', ':id') }}";
                        urldestroy = urldestroy.replace(':id', data);
                        html += `
                            <form method="post" action="` + urldestroy + `" class="mb-0">
                                @csrf @method('delete')
                                <button class="btn btn-sm bg-gradient btn-danger" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                    Hapus
                                </button>
                            </form>
                                `;
                        html += '</div>';
                        return html;
                    }
                },

            ],
            buttons: "filter",
            filters: @JSON($filters)
        });
    </script>
@endsection
