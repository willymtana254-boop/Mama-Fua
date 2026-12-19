<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Mama Fua</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700,800&family=manrope:600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <main class="mf-auth-wrap">
            <section class="mf-auth-panel">
                <div class="mf-auth-card">
                    <a href="/" class="mf-brand">
                        <span class="mf-brand-mark">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20h16M6 20V9l6-5 6 5v11M9 20v-6h6v6"/></svg>
                        </span>
                        Mama Fua
                    </a>
                    {{ $slot }}
                </div>
            </section>
            <aside class="mf-auth-art">
                <div class="mf-auth-art-inner">
                    <span class="mf-eyebrow"><span>●</span> Home care, made simple</span>
                    <h2>More time for what matters.</h2>
                    <p>Book trusted help, manage your requests and keep every cleaning appointment organised in one calm place.</p>
                </div>
            </aside>
        </main>
    </body>
</html>
