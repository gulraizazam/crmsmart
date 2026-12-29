<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->
<head>
    <title>Veloxa Aesthetics | @yield('title')</title>
    <meta charset="utf-8" />
    <meta name="description" content="Veloxa Aesthetics" />
    <meta name="keywords" content="Veloxa Aesthetics" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/svg+xml" href="{{asset('favicon.svg')}}?v=3" />
    <link rel="icon" type="image/x-icon" href="{{asset('favicon.ico')}}?v=3" />
    <link rel="shortcut icon" href="{{asset('favicon.ico')}}?v=3" />
    <link rel="apple-touch-icon" href="{{asset('apple-touch-icon.png')}}?v=3" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(used by all pages)-->
    <link href="{{asset('assets/css/auth/plugins.bundle.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('assets/css/auth/style.bundle.css')}}?v=2" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->
</head>
<!--end::Head-->
<!--begin::Body-->
<body id="kt_body" class="bg-body">
<!--begin::Main-->

@yield('content')

<!--end::Main-->

<!--begin::Javascript-->
<!--begin::Global Javascript Bundle(used by all pages)-->
<script src="{{asset('assets/js/auth/plugins.bundle.js')}}"></script>
<script src="{{asset('assets/js/auth/scripts.bundle.js')}}"></script>
<!--end::Global Javascript Bundle-->
<!--begin::Page Custom Javascript(used by this page)-->
<script src="{{asset('assets/js/auth/general.js')}}"></script>
<script src="{{asset('assets/js/auth/password-reset.js')}}"></script>
<!--end::Page Custom Javascript-->
<!--end::Javascript-->

@include('admin.partials.messages', ['toaster' => true])

</body>
<!--end::Body-->
</html>
