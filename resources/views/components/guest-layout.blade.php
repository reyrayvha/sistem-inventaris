@props(['title' => 'Masuk — Sistem Manajemen Inventaris', 'page' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-page="{{ $page }}" class="min-h-screen bg-slate-100 text-slate-800 antialiased flex items-center justify-center p-4">
    {{ $slot }}
</body>
</html>
