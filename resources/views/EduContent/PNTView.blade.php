@extends('Layout.master')

@section('title', 'Popular Network - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Popular Network
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/Popular Network Technology.jpg') }}" class="img-fluid banner-img rounded-4"
            alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Theo</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">

            Popular Network Technology membahas teknologi jaringan yang banyak digunakan saat ini, termasuk protokol TCP/IP,
            teknologi wireless seperti Wi-Fi dan 5G, serta jaringan cloud. Materi ini memperkenalkan tren terbaru dalam
            jaringan komputer, seperti software-defined networking (SDN) dan Internet of Things (IoT), yang meningkatkan
            efisiensi dan fleksibilitas jaringan.

            <br><br>
            Selain itu, peserta akan mempelajari otomasi jaringan, pemanfaatan cloud untuk manajemen jaringan, dan metode
            menjaga keamanan jaringan modern. Dengan memahami teknologi populer ini, peserta dapat mengikuti perkembangan
            industri IT dan mengaplikasikan solusi jaringan yang efektif dan aman.

        </p>
    </div>


@endsection
