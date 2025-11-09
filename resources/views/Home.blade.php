@extends('Layout.master')

@section('title', 'Home - EduFun')

@section('konten')
    <!-- Banner -->
    <div class="container mt-4">
        <img src="{{ asset('images/banner.jpg') }}" class="img-fluid w-100" style="height: 400px; object-fit: cover;"
            alt="Banner EduFun">
    </div>

    <!-- Articles Section -->
    <div class="container my-5">
        <!-- Article 1 -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3 ">
                    <img src="{{ asset('images/machinelearning.png') }}" class="img-fluid rounded-4"
                        alt="Human and Computer Interaction">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Machine Learning</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Theo</small>
                        </p>
                        <p class="card-text">
                            Machine learning adalah cabang kecerdasan buatan yang memungkinkan komputer belajar dari data
                            dan membuat prediksi....
                        </p>
                        <a href="{{ route('EduContent.MLView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Article 2 -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3 ">
                    <img src="{{ asset('images/software security.jpg') }}" class="img-fluid rounded-4"
                        alt="Software Security">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Software Security</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Jason</small>
                        </p>
                        <p class="card-text">
                            Software Security adalah praktik melindungi aplikasi dan sistem perangkat lunak dari ancaman
                            berbahaya, bug, dan eksploitasi. Materi ini membahas konsep keamanan perangkat lunak, metode
                            pengujian keamanan (seperti penetration testing dan code review), serta best practice dalam
                            menulis kode aman. Peserta juga akan mempelajari enkripsi, autentikasi, dan kontrol akses untuk
                            mencegah kebocoran data dan serangan siber.
                        </p>
                        <a href="{{ route('EduContent.SSView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>
    @endsection
