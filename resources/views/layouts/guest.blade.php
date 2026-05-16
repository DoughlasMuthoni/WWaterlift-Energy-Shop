<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Waterlift Energy') }}</title>
    <link rel="icon" type="image/png" href="/images/logo.png">
    <link rel="shortcut icon" href="/images/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-dark-text antialiased bg-surface min-h-screen flex flex-col items-center justify-center py-10 px-4">
    <a href="{{ route('home') }}" class="mb-8 block">
        <img src="/images/logo.png" alt="Waterlift Energy" class="h-14 w-auto mx-auto">
    </a>
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-border px-8 py-8">
        {{ $slot }}
    </div>
    @livewireScripts
</body>
</html>
