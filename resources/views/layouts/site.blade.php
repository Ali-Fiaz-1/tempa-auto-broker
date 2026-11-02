<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Tampa Auto Broker, 15 years sourcing vehicles, arranging financing, leasing and credit restoration across Florida. Tell us the car you want.')">

    <title>@hasSection('title')@yield('title') | {{ config('broker.business.short_name') }}@else{{ config('broker.business.name') }}@endif</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/site.css', 'resources/js/site.js'])
    @stack('head')
</head>
<body class="tab-site">
    @include('partials.site-header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.site-footer')
    @include('partials.chat-widget')

    @stack('scripts')
</body>
</html>
