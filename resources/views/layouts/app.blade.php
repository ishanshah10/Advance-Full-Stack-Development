<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrftoken" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Institute')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <x-navbar />

    <main class="container">

        <x-alert />

        @yield('content')

    </main>

    <x-footer />

</body>
</html>