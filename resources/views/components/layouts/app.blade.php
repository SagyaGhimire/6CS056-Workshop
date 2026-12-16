
@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>{{ $title }} | Training Institute</title>
</head>

<body class="min-h-screen flex flex-col bg-[#F8F1E3] text-[#4A3025]">

    <x-navbar />

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <x-alert />

        {{ $slot }}

    </main>

    <x-footer />

</body>
</html>
