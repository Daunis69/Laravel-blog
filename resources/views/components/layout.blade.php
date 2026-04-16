<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? "Blog" }}</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body class="windows-desktop">
    <div class="desktop-shell">
        <div class="desktop-panel">
            <div class="desktop-header">
                <span class="desktop-title">{{ $title ?? 'Blog' }}</span>
            </div>

            <div class="desktop-body">
                <aside class="start-panel">
                    <div class="start-grid">
                        <a href="/blog" class="start-app">Blog</a>
                        <a href="/categories" class="start-app">Kategorijas</a>
                    </div>
                    <x-navigation />
                </aside>

                <main class="desktop-content">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>
</body>
</html>