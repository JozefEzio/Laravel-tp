<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}


</head>

<body class="d-flex flex-column min-vh-100">
    @include('partials.navbar')
    <div class="container-fluid flex-grow-1">
        <div class="row">
            <div class="col-2 p-0">
                @include('partials.sidebar')
            </div>
            <div class="col-10 p-4">
                @yield('content')
            </div>
        </div>
    </div>
    @include('partials.footer')
</body>

</html>
