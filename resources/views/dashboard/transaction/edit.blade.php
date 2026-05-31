@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Stok Gudang</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Stok Gudang</a></li>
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
                        <h4 class="mb-0">Ubah Stok  @if ($transaction->status == 'DEBIT')
                            <span>Masuk</span>
                            @else
                            <span>Keluar</span>
                        @endif </h4>
                        
                        <a href=" @if ($transaction->status == 'DEBIT')
                        {{route('transaction.transin')}}
                        @else
                        {{route('transaction.transout')}}
                        @endif" class="btn btn-sm btn-primary"> <i class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{route('transaction.update',$transaction->id)}}" method="post">
                        @csrf
                        @method('put')
                        <div class="form-group row">
                          <label for="status" class="col-sm-2 col-form-label">Status</label>
                          @error('status')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                          @enderror
                          <div class="col-sm-10">
                            <select name="status" id="status" class="form-control">
                                @if ($transaction->status == 'DEBIT')
                                    <option value="DEBIT" selected>Stok Masuk</option>
                                @endif
                                @if ($transaction->status == 'KREDIT')
                                <option value="KREDIT" selected>Stok Keluar</option>
                                @endif
                            </select>
                          </div>
                        </div>
                        <div class="form-group row">
                            <label for="date" class="col-sm-2 col-form-label">Tanggal</label>
                            @error('date')
                              <div class="text-danger">
                                  {{ $message }}
                              </div>
                            @enderror
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="date" name="date" value="{{$transaction->date}}" required>
                            </div>
                        </div>
                        <div class="form-group row">
                          <label for="typestok_id" class="col-sm-2 col-form-label">Nama Jenis Barang</label>
                          @error('typestok_id')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                          @enderror
                          <div class="col-sm-10">
                            <select name="typestock_id" id="typestock_id" class="form-control" required>
                                <option value="" disabled selected>Pilih Jenis Barang</option>
                                @foreach ($typestocks as $typestock)
                                    <option value="{{$typestock->id}}" @if ($typestock->id == $transaction->typestock_id)
                                        selected
                                    @endif>{{$typestock->name}}</option> 
                                @endforeach
                            </select>
                          </div>
                        </div>
                        
                        <div class="form-group row">
                          <label for="nominal" class="col-sm-2 col-form-label">Jumlah</label>
                          @error('nominal')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                          @enderror
                          <div class="col-sm-10">
                            <input type="number" class="form-control" id="qty" name="qty" value="{{$transaction->qty}}" required>
                          </div>
                        </div>

                        @if ($transaction->status == 'KREDIT')   
                            <div class="form-group row">
                                <label for="pjname" class="col-sm-2 col-form-label">Nama Penanggung Jawab</label>
                                @error('pjname')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                                <div class="col-sm-10">
                                <input type="text" class="form-control" id="pjname" name="pjname" value="{{$transaction->pjname}}" required>
                                </div>
                            </div>
                            <div class="form-group row">
                            <label for="category" class="col-sm-2 col-form-label">Kategori</label>
                            @error('category')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="col-sm-10">
                                <select name="category" id="category" class="form-control" required>
                                    <option value="Pembagian Warga" @if ($transaction->category == 'Pembagian Warga' )
                                        selected
                                    @endif>Pembagian Warga</option>
                                    <option value="Pembagian Donatur" @if ($transaction->category == 'Pembagian Donatur' )
                                        selected
                                    @endif>Pembagian Donatur</option>
                                    <option value="Pembagian Tenaga Kerja" @if ($transaction->category == 'Pembagian Tenaga Kerja' )
                                        selected
                                    @endif >Pembagian Tenaga Kerja</option>
                                </select>
                            </div>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

@endsection

@section('js')
<script>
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
