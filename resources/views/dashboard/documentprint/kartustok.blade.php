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
    <title>Laporan Gudang</title>
    <style>
        @import url('https://fonts.cdnfonts.com/css/algeria');

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12pt;
        }

        table,
        tr,
        th,
        td {
            border: 1px solid black;
        }

        tr {
            line-height: 14px;
        }

        @page {
            size: Legal;
            margin: 15;
        }
    </style>

</head>

<body>
    <img src="{{ asset('') }}assets/img/logo/kop-amplop.jpg" alt="" height="100px">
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
        LAPORAN PEROLEHAN DAGING <br> PANITIA HARI RAYA IDUL ADHA 1445 H/2024 M
    </h4>
    <br>
    <h6> <b>I. Perolehan Daging</b> </h6>
    <table style="width:100%" class="table table-bordered">
        <thead>
            <tr class="text-center">
                <th rowspan="2">No</th>
                <th rowspan="2">Jenis</th>
                <th rowspan="2">Jumlah</th>
                <th colspan="2">Hasil</th>
            </tr>
            <tr class="text-center">
                <th scope="col">Total</th>
                <th scope="col">Satuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($datas as $key => $data)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $data['typename'] }}</td>
                    <td class="text-center">{{ $data['total'] }}</td>
                    <td class="text-center">{{ $data['totalkg'] }}</td>
                    <td>{{ $data['unit'] }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="2" align="center"><b>Total</b></td>
                <td class="text-center">{{ $totalqty }}</td>
                <td class="text-center">{{ $totalkg }}</td>
            </tr>
        </tbody>
    </table>
    <h6><b> II. Perolehan Organ Hewan Qurban</b></h6>
    <table style="width:100%" class="table table-bordered">
        <thead>
            <tr class="text-center">
                <th rowspan="2">No</th>
                <th rowspan="2">Jenis</th>
                <th rowspan="2">Jumlah</th>
                <th colspan="2">Hasil</th>
            </tr>
            <tr class="text-center">
                <th scope="col">Total</th>
                <th scope="col">Satuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataorgans as $key => $data)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $data['typename'] }}</td>
                    <td class="text-center">{{ $data['total'] }}</td>
                    <td class="text-center">{{ $data['totalkg'] }}</td>
                    <td>{{ $data['unit'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <div class="row justify-content-center text-center">
        <div class="col">
            <p style="margin-top: 160px"><b>Mengetahui,</b> <br> Ketua</p>
            <br>
            <p><b>Rifky Ardiono P</b></p>
        </div>
        <div class="col">
            <p style="margin-top:300px">Pengurus Takmir Langgar Wakaf <br> Nurul Huda</p><br>
            <p><b>Ust. Kelik Gunarto</b></p>
        </div>
        <div class="col">
            <p>Surabaya, 17 Juni 2024 <br> Panitia Hari Raya Idul Adha</p>
            <p style="margin-top:-20px">Pengawas</p><br><br>
            <p><b>H. Moch Sohib</b></p><br>
            <p style="margin-top:-20px">Sekretaris</p><br>
            <p><b>Muhammad Muchtarul Hanif</b></p>
        </div>
    </div>


    <div class="ttd">
        <img src="{{ asset('') }}/assets/img/signature/ttdsyaiful.png" alt="" width="120px"
            style="margin-top: -400px; margin-left:60px">
        <img src="{{ asset('') }}/assets/img/signature/ttdkelik2.png" alt="" width="100px"
            style="margin-top: -130px; margin-left:130px">
        <img src="{{ asset('') }}/assets/img/signature/ttdhanif.png" alt="" width="40px"
            style="margin-top: -470px; margin-left:610px">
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
