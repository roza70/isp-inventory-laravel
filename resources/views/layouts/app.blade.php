<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') === 'Laravel' ? 'ISP Inventory Management' : config('app.name', 'ISP Inventory Management') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="isp-app-shell">

        {{-- Sidebar & Topbar --}}
        @include('layouts.navigation')

        {{-- Optional page heading --}}
        @isset($header)
        <div class="isp-page-header">
            {{ $header }}
        </div>
        @endisset

        {{-- Main page content --}}
        <main class="container-fluid px-4 py-4">
            @hasSection('content')
            @yield('content')
            @else
            {{ $slot ?? '' }}
            @endif
        </main>

    </div>
</body>

</html>