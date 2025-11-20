@extends('layouts.maindesign')

@section('content')

<div class="container py-5">

    <h1 class="text-center mb-4">Latest News</h1>

    <div class="row">

        <!-- NEWS 1 -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('front_end/assets/img/news1.jpg') }}" class="card-img-top" alt="News">
                <div class="card-body">
                    <h5 class="card-title">Judul Berita 1</h5>
                    <p class="card-text text-muted">Ringkasan berita singkat ditampilkan di sini.</p>
                    <a href="#" class="btn btn-primary">Read more</a>
                </div>
            </div>
        </div>

        <!-- NEWS 2 -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('front_end/assets/img/news2.jpg') }}" class="card-img-top" alt="News">
                <div class="card-body">
                    <h5 class="card-title">Judul Berita 2</h5>
                    <p class="card-text text-muted">Ringkasan berita singkat ditampilkan di sini.</p>
                    <a href="#" class="btn btn-primary">Read more</a>
                </div>
            </div>
        </div>

        <!-- NEWS 3 -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ asset('front_end/assets/img/news3.jpg') }}" class="card-img-top" alt="News">
                <div class="card-body">
                    <h5 class="card-title">Judul Berita 3</h5>
                    <p class="card-text text-muted">Ringkasan berita singkat ditampilkan di sini.</p>
                    <a href="#" class="btn btn-primary">Read more</a>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
