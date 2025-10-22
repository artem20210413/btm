<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPM&#160;&#8212; home</title>
    <link rel="stylesheet" href="{{ asset('front/css/main.css') }}">

    <link rel="icon" type="image/x-icon" href="{{asset('front/img/favicons/favicon.svg')}}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('front/img/favicons/apple-touch-icon.png') }}">
</head>

<body>

@include('partials.header')
@include('partials.mobile_menu_popup')
@include('partials.mobile_catalog_popup')
@yield('content')
@include('partials.footer')
@include('partials.cart_popup')
@include('metal_calculator_popup')

<script src="{{ asset('front/js/index.bundle.js') }}"></script>
</body>

</html>
