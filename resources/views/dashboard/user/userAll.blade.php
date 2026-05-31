<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('assets/')}}"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Dashboard - Surabaya Spaces</title>

    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('asset/back-end-theme/assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{asset('asset/back-end-theme/assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('asset/back-end-theme/assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('asset/back-end-theme/assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('asset/back-end-theme/assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('asset/back-end-theme/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{asset('asset/css/plugin/datatables/datatables.min.css')}}">
    <link rel="stylesheet" href="{{ asset('asset/back-end-theme/assets/vendor/libs/apex-charts/apex-charts.css') }}" />

    <!-- Page CSS -->
    @yield('css')

    <!-- Helpers -->
    <script src="{{ asset('asset/back-end-theme/assets/vendor/js/helpers.js')}}"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js')}} in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('asset/back-end-theme/assets/js/config.js')}}"></script>
  </head>

  <body>
    <!-- Content -->

    <h5 class="">Data User</h5>
    <div class="row">
        <!-- Basic Layout -->
        <div class="col-md">
          <div class="card mb-4">
              <div class="card-body table-responsive">
              <table class="table table-striped display" id="user_table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Foto</th>
                        <th>Level</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)    
                    <tr>
                        <td>1</td>
                        <td>
                            {{$user->name}}
                        </td>
                        <td>{{$user->email}}</td>
                        <td>
                           <img src="{{asset('asset/img/default-photo.png')}}" width="50px" alt="">
                        </td>
                        <td>
                            {{$user->role_name}}
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="javascript:void(0)" title="Pilih data : {{$user->name}}" onclick="pilih(this)" data-id="{{Crypt::encrypt($user->id)}}" 
                                data-nama="{{$user->name}}" data-email="{{$user->email}}" data-level="{{$user->role_name}}" data-nik="{{$user->nik}}" data-toggle="tooltip" 
                                class="btn btn-warning waves-effect waves-light btn-sm"><i class="bx bxl-telegram"></i>Pilih</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
    </div>

   
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('asset/back-end-theme/assets/vendor/libs/jquery/jquery.js')}}"></script>
    <script src="{{ asset('asset/back-end-theme/assets/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{ asset('asset/back-end-theme/assets/vendor/js/bootstrap.js')}}"></script>
    <script src="{{ asset('asset/back-end-theme/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>

    <script src="{{ asset('asset/back-end-theme/assets/vendor/js/menu.js')}}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('asset/back-end-theme/assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>

    <!-- Main JS -->
    <script src="{{ asset('asset/back-end-theme/assets/js/main.js')}}"></script>

    <!-- Page JS -->
    <script src="{{ asset('asset/back-end-theme/assets/js/dashboards-analytics.js')}}"></script>
    <script src="{{asset('asset/js/plugin/datatables/datatables.min.js')}}"></script>
    <script src="{{asset('asset/js/plugin/html2canvas/html2canvas.min.js')}}"></script>
    <script src="{{asset('asset/js/plugin/sweetalert2/sweetalert2.min.js')}}"></script>
    <script src="{{asset('asset/js/plugin/sweetalert2/sweetalert2.min.js')}}"></script>
    <script src="{{asset('asset/js/plugin/qrcode/qrcode.min.js')}}"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    @include('sweetalert::alert')
    <script>
        $(document).ready( function () {
            $('#user_table').DataTable();
        } );

        function pilih(a) { 
          if('{{$act}}' == 'create'){
            window.opener.document.getElementById('id_user').value = $(a).data('id');
            window.opener.document.getElementById('email').value = $(a).data('email');
            window.opener.document.getElementById('name').value = $(a).data('nama');

          }else if('{{$act}}' == 'edit'){
            window.opener.document.getElementById('id_user_edit').value = $(a).data('id');
            window.opener.document.getElementById('email_edit').value = $(a).data('email');
            window.opener.document.getElementById('name_edit').value = $(a).data('nama');
          }
          window.close();
         }
    </script>
    @yield('js')
    
	
  </body>
</html>
