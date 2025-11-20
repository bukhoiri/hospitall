<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'One Health')</title>

    <!-- Frontend CSS -->
    <link rel="stylesheet" href="{{ asset('front_end/assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('front_end/assets/css/maicons.css') }}">
    <link rel="stylesheet" href="{{ asset('front_end/assets/css/theme.css') }}">
</head>

<body>

    @include('layouts.navbar')

    <!-- Tempat isi konten halaman -->
    @yield('content')

    @include('layouts.footer')

    <!-- Frontend JS -->
    <script src="{{ asset('front_end/assets/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
