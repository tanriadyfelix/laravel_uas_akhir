<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Laravel UAS')</title>
    @include('layouts.bootstrap')
</head>
<body>
    @include('layouts.navbar')

    <main class='py-4'>
        @yield('content')
    </main>

    @include('layouts.footer')
</body>
</html>