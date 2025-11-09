@extends('Layout.master')

@section('title', 'Home - EduFun')

@section('konten')
    <div class='container mt-5'>
        <h1 class='fw-semibold'>Network Security</h1>
    </div>


    <div class="container my-5">
        <!-- Article 1 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3 ">
                    <img src="{{ asset('images/software security.jpg') }}" class="img-fluid rounded-4" alt="Software Security">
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

        <!-- Article 2 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3">
                    <img src="{{ asset('images/Network Administration.jpg') }}" class="img-fluid rounded-4"
                        alt="Network Administration">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Network Administration</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Jason</small>
                        </p>
                        <p class="card-text">
                            Network Administration mencakup pengelolaan dan pemeliharaan jaringan komputer agar berjalan
                            lancar, aman, dan efisien. Materi ini meliputi konfigurasi router dan switch, manajemen IP
                            address, monitoring jaringan, troubleshooting, serta implementasi keamanan jaringan seperti VPN
                            dan firewall. Peserta belajar cara mengatur jaringan lokal dan perusahaan untuk mendukung
                            komunikasi data yang stabil dan aman.
                        </p>
                        <a href="{{ route('EduContent.NetworkAdminView') }}"
                            class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>


        <!-- Article 3 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3">
                    <img src="{{ asset('images/Popular Network Technology.jpg') }}" class="img-fluid rounded-4"
                        alt="Popular Network Technology">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Popular Network Technology</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Jason</small>
                        </p>
                        <p class="card-text">
                            Popular Network Technology membahas teknologi jaringan yang banyak digunakan saat ini, termasuk
                            protokol TCP/IP, teknologi wireless (Wi-Fi, 5G), jaringan cloud, dan Internet of Things (IoT).
                            Peserta akan memahami tren terbaru dalam jaringan komputer, termasuk software-defined networking
                            (SDN) dan network automation, yang membantu meningkatkan efisiensi dan keamanan jaringan modern.
                        </p>
                        <a href="{{ route('EduContent.PNTView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
