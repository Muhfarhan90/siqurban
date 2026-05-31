@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Pemasukan</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Pemasukan</a></li>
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
                        <h4 class="card-title">Data Pemasukan</h4>
                        <a href="{{route('finance.createin')}}" class="btn btn-primary" title="Tambah"> <i class="fa fa-plus-circle"></i> Tambah</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="datatable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nominal</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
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
        var url = "{{ route('finance.datatableincome') }}";
        var datatable = new Datatable({
            title: "Data Pemasukan",
            csrf: "{{ csrf_token() }}",
            url: url,
            columns: [
                {
                    title: 'No.',
                    data: 'id',
                    className: 'column_number text-center',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    title: 'Nominal',
                    data: 'nominal',
                    className: 'column_nominal',
                    render: function (data, type, row, meta) {
                        return formatRupiah(data,'Rp. ');
                    }
                },
                {
                    title: 'Keterangan',
                    data: 'description',
                    className: 'column_description'
                },
                {
                    title: 'Status',
                    data: 'status',
                    className: 'column_status',
                    render: function (data, type, row, meta) {
                        if(data == 'DEBIT'){
                            return 'Pemasukan';
                        }else{
                            return 'Pengeluaran';
                        }
                    }
                },
                {
                    title: 'Tanggal',
                    data: 'date',
                    className: 'column_date'
                },
                {
                    title: 'Tindakan',
                    data: 'id',
                    className: 'column_action td_action',
                    render: function ( data, type, row, meta ) {
                        var html = "<div class='d-flex'>";
                            var urledit = "{{ route('finance.edit',':id') }}";
                            urledit = urledit.replace(':id', data);
                            html += `
                                <a href="`+urledit+`" class="btn btn-sm bg-gradient btn-primary me-2" title="Ubah">
                                    <i class="fa fa-pencil align-bottom me-1"></i>
                                    Ubah
                                </a>`;
                            var urldestroy = "{{ route('finance.destroy',':id') }}";
                            urldestroy = urldestroy.replace(':id', data);
                            html += `
                            <form method="post" action="` + urldestroy + `" class="mb-0">
                                @csrf @method("delete")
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
            buttons: "default",
        });

        /* Fungsi */
        function formatRupiah(angka, prefix)
        {
            var number_string = angka.toString().replace(/[^,\d]/g, ''),
                split    = number_string.split(','),
                sisa     = split[0].length % 3,
                rupiah     = split[0].substr(0, sisa),
                ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
                
            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
        }
    </script>
@endsection