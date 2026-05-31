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
    <title>{{ $data->name }} - Pengantar</title>
    <style>
        @import url('https://fonts.cdnfonts.com/css/algeria');

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12pt;
        }

        @page {
            size: Legal;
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
    <hr color="blac" style="width: 100%;margin-top:2px">
    <div class="row">
        <div class="col align-self-start">
        </div>
        <div class="col-6 align-self-center">
        </div>
        <div class="col align-self-end" style="font-family: 'Times New Roman', Times, serif;font-size:12pt">
            <p style="">Surabaya, 21 April 2026</p>
        </div>
    </div>

    <table>
        <tr style="line-height: 18px">
            <td style="width:100px">Nomor</td>
            <td>:</td>
            <td>{{ $nomor }}/PHBI/LWNH/VI/2026</td>
        </tr>
        <tr style="line-height: 18px">
            <td>Lampiran</td>
            <td>:</td>
            <td>-</td>
        </tr>
        <tr style="line-height: 18px">
            <td>Perihal</td>
            <td>:</td>
            <td><b> Permohonan Bantuan Hewan Qurban</b></td>
        </tr>
    </table>

    <br>

    <p>
        Kepada Yth. <br>
        <b>{{ $data->name }}</b> <br>
        di_ <br>
        &nbsp&nbsp&nbsp&nbsp&nbsp Tempat
    </p><br><br>
    <b>Assalamu’alaikum wa Rahmatullahi wa Barakatuh</b><br>
    <p style="text-align: justify;">
        &nbsp&nbsp&nbsp&nbsp&nbsp Alhamdulillah, sholawat dan salam semoga senantiasa tercurahkan pada para Nabi dan
        Rosul para mujahid Rosulullah Muhammad SAW, juga bagi para sahabatnya, serta para penerus risalah da’awah Islam
        yang Istiqomah hingga hari akhir.
        <br>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Sehubungan akan datangnya Hari Raya Idul Adha/ Hari Raya Qurban 10 Dzulhijah
        1447 H ( 27 Mei 2026 ), pada kesempatan ini kami Panitia Hari Raya Idul Adha Langgar Wakaf Nurul Huda mengajak
        kaum Muslimin dan Muslimat yang berniat untuk berqurban dan berkenan menitipkan penyaluran hewan Qurban di
        Langgar Wakaf Nurul Huda dengan bentuk :
        <br><br>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp 1. Kambing
        <br>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp 2. Sapi
        <br>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp 3. Sapi Patungan @ Rp. 3.000.000 / Per Orang
        <br>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp 4. Shodaqoh
        <br>
        <br> Rekening Transfer melalui
        <br> <b>Bank BCA : 3880685359</b>/ An. Muhammad Muchtarul Hanif
        <br><br> &nbsp&nbsp&nbsp&nbsp&nbsp Demikian permohonan kami, atas perhatian dan kebaikan
        Bapak/Ibu/Suadara/saudari kami ucapkan terima kasih.
        <br><br> <b>Billahittaufieq wal Hidayah. Wassalamu’alaikum wa Rahmatullahi wa Barakaatuh</b>
    </p><br>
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

    <div style="font-size: 14px;position: absolute; bottom: 0;width: 100%; ">
        <div class="line-group d-flex justify-content-center">
            <div class="line-header" style="border: 0.3px black solid;height: 0px; width: 100%;"></div>
        </div>
        <p> <b> <i>Contoct Person</i></b> : Ust. Kelik Gunarto – 085649093331, Muhammad Farhan Hidayatulloh – 083164761087,
            Alfan Firman Ramadan - 0895806425411
        </p>
    </div>

    <div class="ttd">
        <img src="{{ asset('assets/img/signature/ttdkelik2.png') }}" alt="" width="110px"
            style="margin-top: -350px; margin-left:55px">
        <img src="{{ asset('assets/img/signature/ttdfarhan2.png') }}" alt="" width="100px"
            style="margin-top: -440px; margin-left:600px">
        <img src="{{ asset('assets/img/signature/ttdsutar.png') }}" alt="" width="100px"
            style="margin-top: -230px; margin-left:340px">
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
