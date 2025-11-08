<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Portal berita terkini dan terpercaya')">
    <title>@yield('title', 'Berita')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- SEO Tags -->
    <meta property="og:title" content="@yield('title', 'Berita')" />
    <meta property="og:description" content="@yield('meta_description', 'Portal berita terkini dan terpercaya')" />
    <meta property="og:type" content="website" />
    <meta name="twitter:card" content="summary_large_image" />
    <!-- Color scheme follows system preference -->
    <meta name="color-scheme" content="light dark">
</head>
<body class="min-h-screen flex flex-col bg-white dark:bg-gray-900 transition-colors">
    @include('partials.header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
