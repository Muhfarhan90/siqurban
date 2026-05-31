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
    <title>{{ $data->name }} - Amplop</title>
    <style>
        @import url('https://fonts.cdnfonts.com/css/algeria');
    </style>

</head>

<body style="">
    <img src="{{ asset('assets/img/logo/kop-amplop.jpg') }}" alt="" height="100px" style="margin-left:40px">
    <div class="d-flex justify-content-between" style="margin-top:-90px;margin-left:60px">
        <div class="col">
            <h1 style="font-family: 'Algerian', sans-serif;font-weight:500;font-size:24pt" class="text-center">LANGGAR
                WAKAF NURUL HUDA</h1>
            <p style="font-family:Arial, Helvetica, sans-serif;font-weight:bold;font-size:14pt; margin-top:-15px"
                class="text-center">DHARMAHUSADA DALAM NO. 6C SURABAYA</p>
            <p style="font-family:Arial, Helvetica, sans-serif;font-weight:bold;font-size:14pt; margin-top:-23px"
                class="text-center">TELP. 081234068210, 087745758   128</p>
        </div>
    </div>
    <div class="line-group d-flex justify-content-center">
        <div class="line-header" style="border: 0.3px black solid;height: 0px; width: 100%;"></div>
    </div>
    <br>
    <div class="row">
        <div class="col align-self-start">
        </div>
        <div class="col-2 align-self-center">
        </div>
        <div class="col align-self-end" style="font-family: 'Times New Roman', Times, serif;font-size:12pt">
            <p>Kepada</p>
            <p style="margin-top:-15px">Yth. {{ $data->name }}</p>
            <p style="margin-top:-15px">{{ $data->address }}</p>
            <p style="margin-top:-15px">{{ $data->city }}</p>
        </div>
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
