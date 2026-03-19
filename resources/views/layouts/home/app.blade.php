<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Manhwa343</title>
    <link rel="shortcut icon" href="/assets/logo.png" type="image/x-icon">
    <link href="/font-awesome/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts: Modern Anime/Manhwa Vibe -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Outfit', sans-serif; }
        /* Hide scrollbar for a cleaner look */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #4f46e5; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #6366f1; }
    </style>
</head>

<body class="bg-[#0b0f19] text-gray-200 antialiased selection:bg-indigo-500 selection:text-white overflow-x-hidden relative">
    <x-stackable-toast />
    @yield('content')
    <script type="module" src="/js/home.js"></script>
</body>

</html>
