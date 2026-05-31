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
    <title>{{ $data->name }} - Pengantar Terimakasih</title>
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
    <div class="row">
        <div class="col-6 align-self-start">
            <table>
                <tr style="line-height: 18px">
                    <td style="width:100px">Nomor</td>
                    <td>:</td>
                    <td>{{ $nomor }}/PHBI/LWNH/VI/2026</td>
                </tr>
                <tr style="line-height: 18px">
                    <td>Lampiran</td>
                    <td>:</td>
                    <td>1 ( satu ) bendel</td>
                </tr>
                <tr style="line-height: 18px">
                    <td>Perihal</td>
                    <td>:</td>
                    <td><b> Ucapan Terima Kasih</b></td>
                </tr>
            </table>
        </div>
        <div class="col-3 align-self-center">
        </div>
        <div class="col align-self-end" style="font-family: 'Times New Roman', Times, serif;font-size:12pt">
            <p style="">Surabya, 27 Mei 2026</p>
            <p>
                Kepada <br>
                Yth. <b>{{ $data->name }}</b> <br>
                di_ <br>
                &nbsp&nbsp&nbsp&nbsp&nbsp Tempat
            </p>
        </div>
    </div>

    <br>
    <b>Assalamu’alaikum wa Rahmatullahi wa Barakatuh</b><br>
    <p style="text-align: justify;">
        &nbsp&nbsp&nbsp&nbsp&nbsp Alhmadulillah puji dan syukur kami panjatkan kehadirat Allah SWT yang telah memberikan
        karuniaNya sehingga Panitia Hari Raya Idul Adha 1447 H/2026 M Langgar Wakaf Nurul Huda dimudahkan untuk
        menjalankan berbagai amaliah yang kami harapkan keridhloaNya.
        <br>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Selanjutnya ucapan terima kasih kami sampaikan kepada
        Bapak/Ibu/Saudara/saudari para Mudhohi,Donatur ,Muslimin dan Muslimat yang telah berbagi kebaikan dan pahala
        dengan memberi kepercayaan kepada Panitia Hari Raya Idul Adha 1447 H/2026 M Langgar Wakaf Nurul Huda dalam
        mengelola hewan qurbannya pada tahun ini Jazahumulllohu khoiron. Semoga Allah memberikan balasan kebaikan kepada
        para Bapak/Ibu Muslimin dan Muslimat, Kami lampirkan pula Laporan Kegiatan Hari Raya Idul Adha 1447 H/ 2026 M
        Langgar Wakaf Nurul Huda
        <br><br> <b>Billahittaufieq wal Hidayah. Wassalamu’alaikum wa Rahmatullahi wa Barakaatuh</b>
    </p><br><br>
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
            <p><b>Muhammad Farhan Hidayatulloh</b></p>
        </div>
    </div>

    <div style="font-size: 14px;position: absolute; bottom: 0;width: 100%; ">
        <div class="line-group d-flex justify-content-center">
            <div class="line-header" style="border: 0.3px black solid;height: 0px; width: 100%;"></div>
        </div>
        <p> <b> <i>Contoct Person</i></b> : Ust. Kelik Gunarto – 085649093331, Muhammad Farhan Hidayatulloh –
            083164761087,
            Alfan Firman Ramadan - 0895806425411
        </p>
    </div>

    <div class="ttd">
        <img src="{{ asset('') }}assets/img/signature/ttdrifky.png" alt="" width="120px"
            style="margin-top: -350px; margin-left:60px">
        <img src="{{ asset('') }}assets/img/signature/ttdhanif.png" alt="" width="40px"
            style="margin-top: -420px; margin-left:600px">
        <img src="{{ asset('') }}assets/img/signature/ttdkelik2.png" alt="" width="100px"
            style="margin-top: -230px; margin-left:320px">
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
