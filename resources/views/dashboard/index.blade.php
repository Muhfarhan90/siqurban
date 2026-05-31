@extends('dashboard.master.app')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Dashboard</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="row">
                @if (auth()->user()->can('view Pekerja'))
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body px-3 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon purple">
                                       <span class="text-white"><i class="fa fa-users"></i></span> 
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Pekerja</h6>
                                    <h6 class="font-extrabold mb-0">{{$employee}} Orang</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @if (auth()->user()->can('view Data Donatur'))
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body px-3 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon purple">
                                        <span class="text-white"><i class="fa fa-donate"></i></span> 
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Pequrban</h6>
                                    <h6 class="font-extrabold mb-0">{{$donatur}} Orang</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @if (auth()->user()->can('view Data Donatur'))
                {{-- <div class="col-md-4">
                    <div class="card">
                        <div class="card-body px-3 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon purple">
                                        <span class="text-white"><i class="fa fa-cat"></i></span> 
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Hewan Qurban</h6>
                                    <h6 class="font-extrabold mb-0">11 Ekor</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                @endif
                @if (auth()->user()->can('view Keuangan'))
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body px-3 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon purple">
                                        <span class="text-white"><i class="fa fa-dollar"></i></span> 
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Saldo Saat ini</h6>
                                    <h6 class="font-extrabold mb-0">Rp.  {{number_format($finance,2)}}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </section>
    </div>
@endsection