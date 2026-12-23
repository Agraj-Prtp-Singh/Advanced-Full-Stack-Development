@props(['title' => 'Home'])
<!DOCTYPE html>
<html lang="en">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
</head>

<body class="min-h-screen bg-gray-50 flex flex-col">
    <x-navbar />

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>

</html>