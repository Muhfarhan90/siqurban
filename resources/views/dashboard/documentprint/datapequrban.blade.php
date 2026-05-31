<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://fonts.cdnfonts.com/css/algeria" rel="stylesheet">
    <title>Data Pequrban</title>
    <style>
        @import url('https://fonts.cdnfonts.com/css/algeria');

        body {
            font-family: Arial;
            font-size: 12pt;
        }

        .content,
        tr,
        th,
        td {
            border: 1px solid black;
        }

        .content tr {
            line-height: 14px;
        }

        @page {
            size: Legal;
            margin: 15;
        }
    </style>

</head>

<body>
    <table class="structure">
        <thead class="header">
            <img src="{{ asset('') }}assets/img/logo/kop-amplop.jpg" alt="" height="100px">
            <div class="d-flex justify-content-between" style="margin-top:-90px;">
                <div class="col">
                    <h1 style="font-family: 'Algerian', sans-serif;font-weight:500;font-size:24pt" class="text-center">
                        LANGGAR WAKAF NURUL HUDA</h1>
                    <p style="font-family:Arial, Helvetica, sans-serif;font-weight:bold;font-size:14pt; margin-top:-15px"
                        class="text-center">DHARMAHUSADA DALAM NO. 6C SURABAYA</p>
                    <p style="font-family:Arial, Helvetica, sans-serif;font-weight:bold;font-size:14pt; margin-top:-23px"
                        class="text-center">TELP. 085334408866, 0818512596</p>
                </div>
            </div>
            <div class="line-group d-flex justify-content-center">
                <div class="line-header" style="border: 0.3px black solid;height: 0px; width: 100%;"></div>
            </div>
            <hr color="black" style="width: 100%;margin-top:2px">
        </thead>
        <tbody>
            <p class="text-center">
                <b>DAFTAR DONATUR QURBAN <br> LANGGAR WAKAF NURUL HUDA TAHUN 2026</b>
            </p>
            <b>
                DAFTAR DONATUR QURBAN
                <table class="table table-bordered content">
                    <thead>
                        <tr class="text-center">
                            <th scope="col" style="width: 30px">No</th>
                            <th scope="col" style="width: 300px">Nama</th>
                            <th scope="col">Alamat</th>
                            <th scope="col" style="width: 30px">Ket</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datas as $num => $data)
                            <tr>
                                <td colspan="4"> <b>
                                        @if ($data['is_money'] == 1)
                                            Shodaqoh
                                        @endif
                                        @if ($data['is_goat'] == 1)
                                            Kambing
                                        @endif
                                        @if ($data['is_aqiqah'] == 1)
                                            Kambing Aqiqah
                                        @endif
                                        @if ($data['is_cow'] == 1)
                                            Sapi {{ $data['numcow'] }}
                                        @endif
                                        @if ($data['is_cowcollect'] == 1)
                                            Sapi {{ $data['numcow'] }}
                                        @endif
                                    </b></td>
                            </tr>
                            @foreach ($data['donaturs'] as $num => $donatur)
                                <tr>
                                    <th class="text-center">{{ $num + 1 }}</th>
                                    <td>{{ $donatur->name }}</td>
                                    <td>{{ $donatur->address }}</td>
                                    <td></td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
                <br><br>
                <div class="row justify-content-center text-center">
                     <div class="col">
            <br>
            <p>Ketua</p><br>
            <p><b>Ust. Kelik Gunarto</b></p>
        </div>
        <div class="col">
            <p style="margin-top:110px">Ketua Yayasan LWNH A/n Pengurus Takmir <br></p><br>
            <p><b>Sutarni</b></p>
            {{-- <p>Ketua Yayasan LWNH</p> --}}
        </div>
        <div class="col">
            <p>Panitia Hari Raya Idul Adha</p>
            <p style="margin-top:-20px">Sekretaris</p><br>
            <p><b>Muhammad Farhan H</b></p>
        </div>
                </div>
        </tbody>
    </table>


    <div class="ttd">
        <img src="{{ asset('') }}/assets/img/signature/ttdrifky.png" alt="" width="120px"
            style="margin-top: -350px; margin-left:60px">
        <img src="{{ asset('') }}/assets/img/signature/ttdkelik2.png" alt="" width="100px"
            style="margin-top: -150px; margin-left:140px">
        <img src="{{ asset('') }}/assets/img/signature/ttdhanif.png" alt="" width="40px"
            style="margin-top: -450px; margin-left:630px">
    </div>







    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>
    -->
</body>
<script>
    window.print();
</script>

</html>
