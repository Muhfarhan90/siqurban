@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Data Pekerja</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Data Pekerja</a></li>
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
                        <h4 class="mb-0">Ubah Data Pekerja</h4>
                        <a href="{{route('employee.index')}}" class="btn btn-sm btn-primary"> <i class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{route('employee.update',$employee->id)}}" method="post">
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
                            <input type="text" class="form-control" id="name" name="name" value="{{$employee->name}}">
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
                            <input type="text" class="form-control" id="address" name="address" value="{{$employee->address}}">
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
                              <input type="number" min="1" max="25" class="form-control" id="rt" name="rt" value="{{$employee->rt}}">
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
                              <input type="number" min="1" max="25" class="form-control" id="rw" name="rw" value="{{$employee->rw}}">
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
                              <input type="text" min="1" max="25" class="form-control" id="village" name="village" value="{{$employee->village}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="city" class="col-sm-2 col-form-label">Jenis Kelamin</label>
                            @error('city')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="col-sm-10">
                                <select name="gender" id="gender" class="form-control">
                                    <option value="Laki-Laki" @if ($employee->gender == 'Laki-Laki') selected
                                    @endif>Laki-Laki</option>
                                    <option value="Perempuan" @if ($employee->gender == 'Perempuan')
                                        selected @endif>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Ubah</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

@endsection

@section('js')
<script>
    function changequrbantype (type){
        console.log(type);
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
