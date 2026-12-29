<!DOCTYPE html>
<html lang="en">
<head>
    <title>Veloxa Aesthetics | @yield('title')</title>
    <meta charset="utf-8" />
    <meta name="description" content="Veloxa Aesthetics Management System" />
    <meta name="keywords" content="Aesthetic Clinic" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/svg+xml" href="{{asset('favicon.svg')}}?v=3" />
    <link rel="icon" type="image/x-icon" href="{{asset('favicon.ico')}}?v=3" />
    <link rel="shortcut icon" href="{{asset('favicon.ico')}}?v=3" />
    <link rel="apple-touch-icon" href="{{asset('apple-touch-icon.png')}}?v=3" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" />
    <link href="{{asset('assets/css/auth/plugins.bundle.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('assets/css/sneat-login.css')}}?v=10" rel="stylesheet" type="text/css" />
</head>
<body class="login-page">

@yield('content')

<script src="{{asset('assets/js/auth/plugins.bundle.js')}}"></script>
<script src="{{asset('assets/js/auth/scripts.bundle.js')}}"></script>
<script src="{{asset('assets/js/auth/general.js')}}?v=2"></script>
<script src="{{asset('assets/js/auth/password-reset.js')}}"></script>

@include('admin.partials.messages', ['toaster' => true])

</body>
</html>
