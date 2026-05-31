<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    <a href="#">SIQURBAN</a>
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>
                <hr>
                <li class="sidebar-item  ">
                    <a href="{{ route('index') }}" class='sidebar-link active'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                @if (auth()->user()->can('view Kepanitiaan'))
                    <li class="sidebar-item has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-diagram-3"></i>
                            <span>Kepanitiaan</span>
                        </a>
                        <ul class="submenu ">
                            <li class="submenu-item ">
                                <a href="#">Jenis Jabatan</a>
                            </li>
                            <li class="submenu-item ">
                                <a href="{{ route('committee.index') }}">Daftar Anggota</a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if (auth()->user()->can('view Pekerja'))
                    <li class="sidebar-item  ">
                        <a href="{{ route('employee.index') }}" class='sidebar-link'>
                            <i class="bi bi-person-square"></i>
                            <span>Pekerja</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->can('view Stok Gudang'))
                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="fa fa-archive"></i>
                            <span>Stok Gudang</span>
                        </a>
                        <ul class="submenu ">
                            @if (auth()->user()->can('view Jenis Stok'))
                                <li class="submenu-item ">
                                    <a href="{{ route('typestock.index') }}">Jenis Stok</a>
                                </li>
                            @endif
                            <li class="submenu-item ">
                                <a href="{{ route('transaction.transin') }}">Stok Masuk</a>
                            </li>
                            <li class="submenu-item ">
                                <a href="{{ route('transaction.transout') }}">Stok Keluar</a>
                            </li>
                            <li class="submenu-item ">
                                <a href="{{ route('transaction.stockcard') }}">Kartu Stok</a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if (auth()->user()->can('view Keuangan'))
                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="fa fa-dollar"></i>
                            <span>Keuangan</span>
                        </a>
                        <ul class="submenu ">
                            <li class="submenu-item ">
                                <a href="{{ route('finance.incomeindex') }}">Pemasukkan</a>
                            </li>
                            <li class="submenu-item ">
                                <a href="{{ route('finance.outcomeindex') }}">Pengeluaran</a>
                            </li>
                            <li class="submenu-item ">
                                <a href="{{ route('finance.showreportfinance') }}">Laporan Keuangan</a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if (auth()->user()->can('view Data Warga'))
                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="fa fa-gift"></i>
                            <span>Data Pembagian</span>
                        </a>
                        <ul class="submenu ">
                            <li class="submenu-item ">
                                <a href="{{ route('citizen.index') }}">Data Warga</a>
                            </li>
                            <li class="submenu-item ">
                                <a href="{{ route('citizengroup.index') }}">Data Kelompok Warga</a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if (auth()->user()->can('view Data Donatur'))
                    <li class="sidebar-item ">
                        <a href="{{ route('donatur.index') }}" class='sidebar-link'>
                            <i class="fa fa-users"></i>
                            <span>Data Donatur</span>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->can('view Data Calon Donatur'))
                    <li class="sidebar-item ">
                        <a href="{{ route('donaturcandidate.index') }}" class='sidebar-link'>
                            <i class="fa fa-users"></i>
                            <span>Data Calon Donatur</span>
                        </a>
                    </li>
                @endif
                @if (auth()->user()->can('view Manajemen Akses'))
                    <li class="sidebar-item  has-sub">
                        <a href="#" class='sidebar-link'>
                            <i class="fa fa-user"></i>
                            <span>Manajemen Pengguna</span>
                        </a>
                        <ul class="submenu ">
                            <li class="submenu-item ">
                                <a href="{{ route('user.index') }}">User</a>
                            </li>
                            <li class="submenu-item ">
                                <a href="{{ route('role.index') }}">Role</a>
                            </li>
                            <li class="submenu-item ">
                                <a href="{{ route('privilege.index') }}">Privilege</a>
                            </li>
                        </ul>
                    </li>
                @endif


            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
