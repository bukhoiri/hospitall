@extends('admin.maindesign')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4">Latest News</h1>

    <div class="row">
        @foreach($news as $item)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <img src="{{ $item['image'] }}" class="card-img-top" alt="News Image">

                    <div class="card-body">
                        <h4>{{ $item['title'] }}</h4>
                        <small class="text-muted">{{ $item['date'] }}</small>
                        <p class="mt-2">{{ $item['content'] }}</p>

                        <a href="#" class="btn btn-primary btn-sm">Read More</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
