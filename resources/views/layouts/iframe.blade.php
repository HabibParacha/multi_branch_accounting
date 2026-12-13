<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>{{ $title ?? env('APP_NAME') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">

    @include('layouts.partials.head')
    <style>
        .bg-skote {
            background-color: #2a3042;
            color: #e9ecef;
        }
        body {
            background-color: transparent !important;
            padding: 10px;
        }
        .main-content {
            margin-left: 0 !important;
            padding-top: 0 !important;
        }
        .page-content {
            padding: 0 !important;
        }
        .footer {
            display: none !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="main-content" style="margin-left: 0 !important;">
        <div class="page-content" style="padding: 0 !important;">
            <div class="container-fluid p-0">
                @yield('content')
            </div>
        </div>
    </div>

    @include('layouts.partials.footer')
</body>
</html>
