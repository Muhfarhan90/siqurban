@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Data Calon Donatur</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Data Calon Donatur</a></li>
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
                        <h4 class="mb-0">Ubah Data Calon Donatur</h4>
                        <a href="{{route('donaturcandidate.index')}}" class="btn btn-sm btn-primary"> <i class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{route('donaturcandidate.update',$donatur->id)}}" method="post">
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
                              <input type="text" class="form-control" id="name" name="name" value="{{$donatur->name}}">
                            </div>
                          </div>
                          <div class="form-group row">
                            <label for="address" class="col-sm-2 col-form-label">Alamat</label>
                            @error('address')
                              <div class="text-danger">
                                  {{ $message }}
                              </div>
                            @enderror
                            <div class="col-sm-10">
                              <input type="text" class="form-control" id="address" name="address" value="{{$donatur->address}}">
                            </div>
                          </div>
                          <div class="form-group row">
                              <label for="rt" class="col-sm-2 col-form-label">RT</label>
                              @error('rt')
                                  <div class="text-danger">
                                      {{ $message }}
                                  </div>
                              @enderror
                              <div class="col-sm-10">
                                <input type="number" min="1" max="25" class="form-control" id="rt" name="rt" value="{{$donatur->rt}}">
                              </div>
                          </div>
                          <div class="form-group row">
                              <label for="rw" class="col-sm-2 col-form-label">RW</label>
                              @error('rw')
                                  <div class="text-danger">
                                      {{ $message }}
                                  </div>
                              @enderror
                              <div class="col-sm-10">
                                <input type="number" min="1" max="25" class="form-control" id="rw" name="rw" value="{{$donatur->rw}}">
                              </div>
                          </div>
                          <div class="form-group row">
                              <label for="village" class="col-sm-2 col-form-label">Kelurahan</label>
                              @error('village')
                                  <div class="text-danger">
                                      {{ $message }}
                                  </div>
                              @enderror
                              <div class="col-sm-10">
                                <input type="text" class="form-control" id="village" name="village" value="{{$donatur->village}}">
                              </div>
                          </div>
                          <div class="form-group row">
                              <label for="city" class="col-sm-2 col-form-label">Kota</label>
                              @error('city')
                                  <div class="text-danger">
                                      {{ $message }}
                                  </div>
                              @enderror
                              <div class="col-sm-10">
                                <input type="text" class="form-control" id="city" name="city" value="{{$donatur->city}}">
                              </div>
                          </div>
                          <div class="form-group row">
                            <label for="nohp" class="col-sm-2 col-form-label">Nomor Telepon</label>
                            @error('nohp')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="col-sm-10">
                              <input type="text" min="1" max="25" class="form-control" id="nohp" name="nohp" value="{{$donatur->nohp}}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Ubah</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

@endsection
