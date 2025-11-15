<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
          theme: $persist(window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
      }"
      x-bind:class="theme">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'C.A.T.S. Platform' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="font-display bg-background-light dark:bg-background-dark">

    <div class="relative flex min-h-screen w-full flex-col items-center justify-center p-4">
        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>