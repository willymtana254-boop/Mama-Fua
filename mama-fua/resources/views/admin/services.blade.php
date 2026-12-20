<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prices - Mama Fua</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="mf-shell">
    <nav class="mf-nav">
        <div class="mf-nav-inner">
            <a href="{{ route('home') }}" class="mf-brand">
                <span class="mf-brand-mark">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20h16M6 20V9l6-5 6 5v11M9 20v-6h6v6"/></svg>
                </span>
                Mama Fua
            </a>
            <div class="mf-nav-actions">
                <a href="{{ route('admin.index') }}" class="mf-btn mf-btn-secondary">Approvals</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="mf-btn mf-btn-secondary">Log out</button></form>
            </div>
        </div>
    </nav>

    <main class="mf-page">
        <section class="mf-welcome">
            <div>
                <h1>Services and prices</h1>
                <p>Prices are in KES. A service at 0, or unticked, is hidden from clients.</p>
            </div>
            <span class="mf-badge">{{ $services->count() }} {{ \Illuminate\Support\Str::plural('service', $services->count()) }}</span>
        </section>

        @if ($errors->any())
            <p class="mf-status-card">{{ $errors->first() }}</p>
        @endif

        <div class="mf-grid mt-5">
            @foreach ($services as $s)
                <article class="mf-card mf-profile">
                    <form method="POST" action="{{ route('admin.services.update', $s) }}" class="flex flex-wrap items-center gap-3">
                        @csrf @method('PATCH')
                        <h3 class="flex-1">{{ $s->name }}</h3>
                        <input type="number" name="price" min="0" value="{{ $s->price }}" class="mf-field" style="width:7rem" aria-label="Price">
                        <label class="mf-service-check">
                            <input type="checkbox" name="active" value="1" @checked($s->active)> Active
                        </label>
                        <button class="mf-btn mf-btn-primary">Save</button>
                    </form>
                </article>
            @endforeach

            <article class="mf-card mf-profile">
                <h3>Add a service</h3>
                <form method="POST" action="{{ route('admin.services.store') }}" class="flex flex-wrap items-center gap-3 mt-3">
                    @csrf
                    <input name="name" placeholder="Service name" required class="mf-field" style="flex:1" aria-label="Service name">
                    <input type="number" name="price" min="0" placeholder="Price" required class="mf-field" style="width:7rem" aria-label="Price">
                    <button class="mf-btn mf-btn-success">Add</button>
                </form>
            </article>
        </div>
    </main>
</div>
</body>
</html>
