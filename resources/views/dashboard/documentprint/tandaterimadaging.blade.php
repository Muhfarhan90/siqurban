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
    <title>Tanda Terima Daging</title>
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
    <br><br>
    <h4 class="text-center">
        <b>TANDA TERIMA DAGING ORANG YANG BERQURBAN</b>
    </h4>
    <br>
    <div class="">
        <table style="width:100%" class="">
            <tr>
                <td>Telah terima dari</td>
                <td>:</td>
                <td>Panitia Hari Raya Idul Adha 1447 H/ 2026 M
                    Langgar Wakaf Nurul Huda
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>Dharmahusada Dalam 6C Surabaya
                </td>
            </tr>
            <tr>
                <td>Berupa</td>
                <td>:</td>
                <td>Daging Hewan Qurban
                </td>
            </tr>
            <tr>
                <td>Nama Penerima</td>
                <td>:</td>
                <td><b>{{ $donatur->name }}</b>
                </td>
            </tr>
            <tr>
                <td>Alamat Penerima</td>
                <td>:</td>
                <td><b>{{ $donatur->address }}</b>
                </td>
            </tr>
            <tr>
                <td>No. Telp</td>
                <td>:</td>
                <td>
                    @if ($donatur->nohp != null)
                        {{ $donatur->nohp }}
                    @else
                        .....................
                    @endif
                </td>
            </tr>
        </table>
        <br>
        <div class="text-center">
            <p>Panitia Hari Raya Idul Adha 1447 H <br>
                Langgar Wakaf Nurul Huda
            </p>
        </div>
    </div>

    <div class="row justify-content-center text-center">
        <div class="col">
            <p style="margin-top: 25px">Yang Menyerahkan</p>
            <br>
            <p class="text-center">( <b>Dhani Maryoso</b> )</p>
            <p class="text-center"><b>Telp. 0851 0801 0740</b></p>
        </div>
        <div class="col">
        </div>
        <div class="col">
            <p>Surabaya, 27 Mei 2026</p>
            <p style="margin-top:-20px">Yang Menerima</p><br>
            <p>(..............................................)</p>
            <p><b>Telp. ..............................</b></p>
        </div>
    </div>
    <br>
    <div class="line-group d-flex justify-content-center">
        <div class="line-header" style="border: 0.1px black solid;height: 0px; width: 100%;"></div>
    </div>
    <br><br><br>
    <h4 class="text-center">
        <b>TANDA TERIMA DAGING ORANG YANG BERQURBAN</b>
    </h4>
    <br>
    <div class="">
        <table style="width:100%" class="">
            <tr>
                <td>Telah terima dari</td>
                <td>:</td>
                <td>Panitia Hari Raya Idul Adha 1447 H/ 2026 M
                    Langgar Wakaf Nurul Huda
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>Dharmahusada Dalam 6C Surabaya
                </td>
            </tr>
            <tr>
                <td>Berupa</td>
                <td>:</td>
                <td>Daging Hewan Qurban
                </td>
            </tr>
            <tr>
                <td>Nama Penerima</td>
                <td>:</td>
                <td><b>{{ $donatur->name }}</b>
                </td>
            </tr>
            <tr>
                <td>Alamat Penerima</td>
                <td>:</td>
                <td><b>{{ $donatur->address }}</b>
                </td>
            </tr>
            <tr>
                <td>No. Telp</td>
                <td>:</td>
                <td>
                    @if ($donatur->nohp != null)
                        {{ $donatur->nohp }}
                    @else
                        .....................
                    @endif
                </td>
            </tr>
        </table>
        <br>
        <div class="text-center">
            <p>Panitia Hari Raya Idul Adha 1447 H <br>
                Langgar Wakaf Nurul Huda
            </p>
        </div>
    </div>

    <div class="row justify-content-center text-center">
        <div class="col">
            <p style="margin-top: 25px">Yang Menyerahkan</p>
            <br>
            <p class="text-center">( <b>Dhani Maryoso</b> )</p>
            <p class="text-center"><b>Telp. 0851 0801 0740</b></p>
        </div>
        <div class="col">
        </div>
        <div class="col">
            <p>Surabaya, 27 Mei 2026</p>
            <p style="margin-top:-20px">Yang Menerima</p><br>
            <p>(..............................................)</p>
            <p><b>Telp. ..............................</b></p>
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

    {{-- <div class="ttd">
        <img src="{{asset('')}}/assets/img/signature/ttdsyaiful.png" alt="" width="120px" style="margin-top: -130px; margin-left:60px">
        <img src="{{asset('')}}/assets/img/signature/ttdkelik2.png" alt="" width="100px" style="margin-top: -130px; margin-left:410px">
      </div> --}}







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
