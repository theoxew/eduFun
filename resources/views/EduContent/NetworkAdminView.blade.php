@extends('Layout.master')

@section('title', 'Network Administration - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Network Administration
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/Network Administration.jpg') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Theo</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            Network Administration mencakup pengelolaan dan pemeliharaan jaringan komputer agar berjalan lancar, aman, dan
            efisien. Materi ini meliputi konfigurasi router dan switch, manajemen IP address, monitoring jaringan,
            troubleshooting, serta implementasi keamanan jaringan seperti VPN dan firewall. Peserta belajar dasar-dasar
            manajemen jaringan yang penting untuk operasi IT sehari-hari.
            <br><br>
            Selain itu, peserta akan memahami bagaimana mengatur jaringan lokal maupun perusahaan untuk mendukung komunikasi
            data yang stabil dan aman. Materi ini juga membahas cara mengidentifikasi masalah jaringan, melakukan optimasi,
            dan memastikan sistem tetap tersedia dan terlindungi dari serangan siber.
        </p>
    </div>


@endsection
