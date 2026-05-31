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
    <title>Laporan Keuangan</title>
    <style>
        @import url('https://fonts.cdnfonts.com/css/algeria');

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12pt;
        }

        @page {
            size: Legal;
            margin: 15;
        }
    </style>

</head>

<body>
    <img src="{{ asset('assets/img/logo/kop-amplop.jpg') }}" alt="" height="100px">
    <div class="d-flex justify-content-between" style="margin-top:-90px;">
        <div class="col">
            <h1 style="font-family: 'Algerian', sans-serif;font-weight:500;font-size:24pt" class="text-center">LANGGAR
                WAKAF NURUL HUDA</h1>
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

    <h4 class="text-center">
        LAPORAN KEUANGAN PANITIA HARI RAYA IDUL ADHA 1446 H/2025 M
    </h4>
    <br>
    <h5><b>A. PEMASUKAN</b></h5>
    <table style="width:100%" class="">
        @foreach ($income as $key => $in)
            <tr>
                <td style="width:50px">{{ $key + 1 }}</td>
                <td style="width:500px">{{ $in->description }}</td>
                <td style="width:50px">Rp. </td>
                <td style="text-align:right;width:100px">{{ number_format($in->nominal, 0, '.') }}</td>
            </tr>
        @endforeach
        <tr>
            <td></td>
            <td></td>
            <td colspan="3" class="">
                <div class="line-group d-flex">
                    <div class="line-header" style="border: 0.1px black solid;height: 0px; width: 100%;"></div>
                </div>
            </td>
            <td style=""></td>
        </tr>
        <tr>
            <td></td>
            <td>Jumlah Pemasukan</td>
            <td>Rp. </td>
            <td style="text-align:right;width:100px">{{ number_format($incometotal, 0, '.') }}</td>
        </tr>
    </table>
    <br><br>
    <h5><b>B. PENGELUARAN</b></h5>
    <table style="width:100%">
        @foreach ($outcome as $key => $in)
            <tr>
                <td style="width:50px">{{ $key + 1 }}</td>
                <td style="width:500px">{{ $in->description }}</td>
                <td style="width:50px">Rp. </td>
                <td style="text-align:right;width:100px">{{ number_format($in->nominal, 0, '.') }}</td>
            </tr>
        @endforeach
        <tr>
            <td></td>
            <td></td>
            <td colspan="3" class="">
                <div class="line-group d-flex">
                    <div class="line-header" style="border: 0.1px black solid;height: 0px; width: 100%;"></div>
                </div>
            </td>
            <td style=""></td>
        </tr>
        <tr>
            <td></td>
            <td>Jumlah Pengeluaran</td>
            <td>Rp. </td>
            <td style="text-align:right;width:100px">{{ number_format($outcometotal, 0, '.') }}</td>
        </tr>
    </table>
    <br><br>
    <h5><b>C. Sisa Saldo</b></h5>
    <table style="width:100%">
        <tr>
            <td></td>
            <td>Sisa Saldo</td>
            <td>Rp. </td>
            <td>{{ number_format($saldo, 0, '.') }}</td>
        </tr>
    </table>
    <br><br>
    <b>NB : Sisa saldo dimasukkan ke kotak infaq Langgar Wakaf Nurul Huda</b>
    <br><br>
    <div class="row justify-content-center text-center">
        <div class="col">
            <p style="margin-top: 125px"><b>Mengetahui,</b> <br> Ketua</p>
            <br><br>
            <p><b>Rifky Ardiono P</b></p>
        </div>
        <div class="col">
        </div>
        <div class="col">
            <p>Surabaya, 27 Juni 2025 <br> Panitia Hari Raya Idul Adha</p>
            <p style="margin-top:-20px">Bendahara</p><br>
            <p><b>Agus Syaiful</b></p>
            <p style="margin-top:10px">Pengurus Takmir Langgar Wakaf <br> Nurul Huda</p><br>
            <p><b>Ust. Kelik Gunarto</b></p>
        </div>
    </div>

    {{-- <div style="font-size: 14px;position: absolute; bottom: 0;width: 100%;height: 2.5rem;  ">
        <div class="line-group d-flex justify-content-center">
          <div class="line-header" style="border: 0.3px black solid;height: 0px; width: 100%;"></div>
        </div>
        <p> <b> <i>Contoct Person</i></b>  :  Agus Syaiful – 085334408866, Sutarni – 0818512596, 
          Muhammad Muchtarul Hanif - 087745758128
        </p>
      </div> --}}

    <div class="ttd">
        <img src="{{ asset('') }}assets/img/signature/ttdrifky.png" alt="" width="120px"
            style="margin-top: -170px; margin-left:60px">
        <img src="{{ asset('assets/img/signature/ttdsyaiful.png') }}" alt="" width="120px"
            style="margin-top: -410px; margin-left:580px">
        <img src="{{ asset('assets/img/signature/ttdkelik2.png') }}" alt="" width="100px"
            style="margin-top: -230px; margin-left:580px">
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
