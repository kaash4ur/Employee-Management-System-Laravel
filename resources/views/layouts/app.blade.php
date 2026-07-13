<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMS Pro</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('styles')
</head>

<body>

    @include('layouts.navbar')

    @include('layouts.sidebar')

    <main class="container-fluid py-4">

        @yield('content')

    </main>

    @include('layouts.footer')

    @yield('scripts')

</body>
</html>