@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Data Jenis Stok</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Data Jenis Stok</a></li>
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
                        <h4 class="mb-0">Ubah Data Jenis Stok</h4>
                        <a href="{{route('typestock.index')}}" class="btn btn-sm btn-primary"> <i class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{route('typestock.update',$data->id)}}" method="post">
                        @csrf
                        @method('put')
                        <div class="form-group row">
                          <label for="name" class="col-sm-2 col-form-label">Nama</label>
                          @error('name')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                          @enderror
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="name" name="name" value="{{$data->name}}">
                          </div>
                        </div>
                        <div class="form-group row">
                          <label for="qty" class="col-sm-2 col-form-label">Nilai</label>
                          @error('qty')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                          @enderror
                          <div class="col-sm-10">
                              <input type="number" step="0.1" class="form-control" id="qty" name="qty" value="{{$data->qty}}">
                          </div>
                        </div>
                        <div class="form-group row">
                          <label for="unit" class="col-sm-2 col-form-label">Satuan</label>
                          @error('unit')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                          @enderror
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="unit" name="unit" value="{{$data->unit}}">
                          </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Ubah</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

@endsection
