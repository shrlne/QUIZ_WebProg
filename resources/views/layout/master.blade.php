<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @include('layout.bootstrap')
</head>
<script src="{{ asset('bootstrap/bootstrap5.2/js/bootstrap.bundle.min.js') }}"></script>

<body style="background-color: #f0f4ef;">
    {{-- Header di luar container supaya full --}}
    @include('layout.header')

    {{-- Konten utama --}}
    <main class="w-100" >
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layout.footer')

    <script src="{{ asset('bootstrap/bootstrap5.2/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>