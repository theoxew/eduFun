@extends('Layout.master')

@section('title', 'IM - EduFun')

@section('konten')
    <div class='container mt-5'>
        <h1 class='fw-semibold'>Data Science</h1>
    </div>


    <div class="container my-5">
        <!-- Article 1 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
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
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3">
                    <img src="{{ asset('images/DL.jpeg') }}" class="img-fluid rounded-4" alt="Machine Learning">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Deep Learning</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Theo</small>
                        </p>
                        <p class="card-text">
                            Deep learning adalah cabang dari machine learning yang menggunakan jaringan saraf tiruan dengan
                            banyak lapisan untuk memproses data...
                        </p>
                        <a href="{{ route('EduContent.DLView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>


        <!-- Article 3 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3">
                    <img src="{{ asset('images/NLP.jpeg') }}" class="img-fluid rounded-4" alt="Machine Learning">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Natural Language Processing</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Theo</small>
                        </p>
                        <p class="card-text">
                            Natural Language Processing adalah cabang kecerdasan buatan yang memungkinkan komputer untuk
                            memahami, menganalisis...
                        </p>
                        <a href="{{ route('EduContent.NLPView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
