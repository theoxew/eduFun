@extends('Layout.master')

@section('title', 'Software Security - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Software Security
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/software security.jpg') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Theo</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            Software Security adalah praktik melindungi aplikasi dan sistem perangkat lunak dari ancaman berbahaya, bug, dan
            eksploitasi. Materi ini membahas konsep keamanan perangkat lunak, metode pengujian keamanan seperti penetration
            testing dan code review, serta best practice dalam menulis kode yang aman. Peserta juga mempelajari teknik
            enkripsi, autentikasi, dan kontrol akses untuk mencegah kebocoran data dan serangan siber.
            <br><br>
            Selain itu, peserta diajarkan bagaimana merancang software dengan prinsip keamanan sejak awal pengembangan
            (secure by design) dan memahami kerentanan umum yang sering dieksploitasi peretas. Dengan pengetahuan ini,
            pengembang dapat membuat aplikasi yang lebih tangguh terhadap ancaman keamanan dan menjaga
            integritas data pengguna.
        </p>
    </div>


@endsection
