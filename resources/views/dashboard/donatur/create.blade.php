@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Data Donatur</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Data Donatur</a></li>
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
                        <h4 class="mb-0">Tambah Data Calon Donatur</h4>
                        <a href="{{route('donatur.index')}}" class="btn btn-sm btn-primary"> <i class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{route('donatur.store')}}" method="post">
                        @csrf
                        @method('post')
                        <div class="form-group row">
                          <label for="name" class="col-sm-2 col-form-label">Nama</label>
                          @error('name')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                          @enderror
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="name" name="name" value="">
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
                            <input type="text" class="form-control" id="address" name="address">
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
                              <input type="number" min="1" max="25" class="form-control" id="rt" name="rt">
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
                              <input type="number" min="1" max="25" class="form-control" id="rw" name="rw">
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
                              <input type="text" min="1" max="25" class="form-control" id="village" name="village">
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
                              <input type="text" min="1" max="25" class="form-control" id="city" name="city">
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
                              <input type="text" min="1" max="25" class="form-control" id="nohp" name="nohp">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="qurbantype" class="col-sm-2 col-form-label">Jenis Qurban</label>
                            @error('qurbantype')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="col-sm-10">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="qurbantype" id="qurbantype" value="cow" onclick="changequrbantype('cow')" checked="checked">
                                            <label class="form-check-label" for="qurbantype">
                                              Sapi Perorangan
                                            </label>
                                        </div>     
                                    </div>    
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="qurbantype" id="qurbantype" value="cowgroup" onclick="changequrbantype('cowgroup')">
                                            <label class="form-check-label" for="qurbantype">
                                              Sapi Perorangan (Keluarga)
                                            </label>
                                        </div>     
                                    </div>    
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="qurbantype" id="qurbantype" value="cowcollect" onclick="changequrbantype('cowcollect')">
                                            <label class="form-check-label" for="qurbantype">
                                              Sapi Kolektif
                                            </label>
                                        </div>     
                                    </div>    
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="qurbantype" id="qurbantype" value="goat" onclick="changequrbantype('goat')">
                                            <label class="form-check-label" for="qurbantype">
                                              Kambing
                                            </label>
                                        </div>     
                                    </div>    
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="qurbantype" id="qurbantype" value="aqiqah" onclick="changequrbantype('goat')">
                                            <label class="form-check-label" for="qurbantype">
                                              Kambing Aqiqah
                                            </label>
                                        </div>     
                                    </div>    
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="qurbantype" id="qurbantype" value="money" onclick="changequrbantype('money')">
                                            <label class="form-check-label" for="qurbantype">
                                              Uang
                                            </label>
                                        </div>     
                                    </div>    
                                </div>
                            </div>
                        </div>

                        <div class="form-group row d-none" id="cowgroup">
                            <label for="cowgroup" class="col-sm-2 col-form-label">Nama Qurban Sapi</label>
                            @error('cowgroup')
                              <div class="text-danger">
                                  {{ $message }}
                              </div>
                            @enderror
                            <div class="col-sm-10">
                                <select name="cowgroup" id="cowgroup" class="form-control select2">
                                    <option value="" selected disabled>Pilih Grup</option>
                                    @foreach ($cowfams as $cowfam)
                                        <option value="{{$cowfam->id}}">{{$cowfam->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row" id="jumlah">
                            <label for="qty" class="col-sm-2 col-form-label">Jumlah</label>
                            @error('qty')
                              <div class="text-danger">
                                  {{ $message }}
                              </div>
                            @enderror
                            <div class="col-sm-10">
                                <input type="number" class="form-control" id="qty" name="qty">
                            </div>
                        </div>
                        <div class="form-group row d-none" id="money">
                            <label for="nominal" class="col-sm-2 col-form-label">Nominal</label>
                            @error('nominal')
                              <div class="text-danger">
                                  {{ $message }}
                              </div>
                            @enderror
                            <div class="col-sm-10">
                              <input type="hidden" class="form-control" id="nominal" name="nominal">
                              <input type="text" class="form-control" id="nominalshow" name="nominalshow">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

@endsection

@section('js')
<script>
    function changequrbantype (type){
        // console.log(type);
        $('#jumlah').addClass('d-none');
        $('#cowgroup').addClass('d-none'); 
        $('#money').addClass('d-none');
        if(type == 'money'){
            $('#money').removeClass('d-none');
        }else if(type == 'cowgroup'){
            $('#cowgroup').removeClass('d-none');
        }else if(type=='cowcollect'){
            $('#jumlah').removeClass('d-none');
            $('#money').removeClass('d-none');
        }else if(type=='is_goat'){
            $('#jumlah').removeClass('d-none');
        }else{
            $('#jumlah').removeClass('d-none');
        }
     };
    $("#nominalshow").on("keyup", function(event) {                
        // When user select text in the document, also abort.
        var selection = window.getSelection().toString(); 
        if (selection !== '') {
            return; 
        }       
        // When the arrow keys are pressed, abort.
        if ($.inArray(event.keyCode, [38, 40, 37, 39]) !== -1) {
            return; 
        }       
        var $this = $(this);            
        // Get the value.   
        var input = $this.val();
        input = input.replace(/[\D\s\._\-]+/g, ""); 
        input = input?parseInt(input, 10):0; 
        $this.val(function () {
            return (input === 0)?"":input.toLocaleString("en-US"); 
        }); 
        $('#nominal').val(Math.trunc(input));  
    });
</script>
    
@endsection
