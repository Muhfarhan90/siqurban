@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Keuangan</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Keuangan</a></li>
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
                        <h4 class="mb-0">Tambah Riwayat Keuangan @if ($status == 'DEBIT')
                                <span>Masuk</span>
                            @else
                                <span>Keluar</span>
                            @endif
                        </h4>

                        <a href=" @if ($status == 'DEBIT') {{ route('finance.incomeindex') }}
                        @else
                        {{ route('finance.outcomeindex') }} @endif"
                            class="btn btn-sm btn-primary"> <i class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('finance.store') }}" method="post">
                        @csrf
                        @method('post')
                        <div class="form-group row">
                            <label for="status" class="col-sm-2 col-form-label">Status</label>
                            @error('status')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="col-sm-10">
                                <select name="status" id="status" class="form-control">
                                    @if ($status == 'DEBIT')
                                        <option value="DEBIT" selected>Pemasukan</option>
                                    @endif
                                    @if ($status == 'KREDIT')
                                        <option value="KREDIT" selected>Pengeluaran</option>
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
                                <input type="date" class="form-control" id="date" name="date">
                            </div>
                        </div>
                        <div class="form-group row">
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
                        <div class="form-group row">
                            <label for="description" class="col-sm-2 col-form-label">Keterangan</label>
                            @error('description')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="col-sm-10">
                                <textarea name="description" class="form-control" id="description" cols="30" rows="5"></textarea>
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
            input = input ? parseInt(input, 10) : 0;
            $this.val(function() {
                return (input === 0) ? "" : input.toLocaleString("en-US");
            });
            $('#nominal').val(Math.trunc(input));
        });
    </script>
@endsection
