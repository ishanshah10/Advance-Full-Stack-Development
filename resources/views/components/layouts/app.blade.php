@props(['title' => 'Training Institute'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('css/tables.css') }}">
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body
    class="
        min-h-screen
        flex
        flex-col
        bg-gray-50
    "
>

    <x-navbar />

   <main
    class="
        flex-1
        w-full
        max-w-7xl
        mx-auto
        px-4
        py-6
    "
    style="margin-top: 30px;"
>
>
    >

        <x-alert />

        {{ $slot }}

    </>

    <x-footer />

</body>
</html>