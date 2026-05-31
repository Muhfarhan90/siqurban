@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Kepanitiaan</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Kepanititan</a></li>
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
                        <h4 class="card-title">Data Panitia</h4>
                        <button class="btn btn-primary" title="Tambah"> <i class="fa fa-plus-circle"></i> Tambah</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="datatable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>Telepon</th>
                                    <th>Jabatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 1; $i <= 50; $i++)
                                <tr>
                                    <td>{{$i}}</td>
                                    <td>Graiden</td>
                                    <td>vehicula.aliquet@semconsequat.co.uk</td>
                                    <td>076 4820 8838</td>
                                    <td>Offenburg</td>
                                    <td>
                                        <div class="btn-group mb-3" role="group" aria-label="Basic example">
                                            <button type="button" class="btn btn-warning" title="Ubah"><i class="fa fa-pencil-alt"></i></button>
                                            <button type="button" class="btn btn-danger" title="Hapus"><i class="fa fa-trash-alt"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @endfor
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
    <script src="{{asset('')}}/helpers/js/clientsidedatatables.js"></script>
    <script>
         var datatable = new Datatable({
            title: "Kepanitiaan",
        });
    </script>
@endsection