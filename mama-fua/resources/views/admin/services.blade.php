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
            <a href="{{ route('home') }}" class="mf-brand">Mamu Fua</a>
            <div class="mf-nav-actions">
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="mf-btn mf-btn-secondary">Log out</button></form>
            </div>
        </div>
    </nav>

    <main class="mf-page mf-dashboard">
        <aside class="mf-sidebar">
            <a href="{{ route('fua.dashboard')}}" class="mf-sidebar-link">My bookings</a>
            <a href="{{ route('fua.services') }}" class="mf-sidebar-link active">My services</a>
            <a href="{{ route('profile.edit') }}" class="mf-sidebar-link">profile</a>
        </aside>

        <div class="mf-content">
            <section class="mf-welcome">
                <div>
                    <h1>My services</h1>
                    <p>Pick everything you offer. Clients can only book what you tick.</p>
                </div>
            </section>

            @if ($errors->any())
                <p class="mf-status-card">{{ $errors->firs() }}</p>
            @endif

            <form method="POST" action="{{ route('fua.service.save') }}" class="mf-card mf-booking">
                @csrf @method('PUT')

                <details class="mf-field mf-field-full" open>
                    <summary class="cursor-pointer font-bold">Select service</summary>
                    <div class="mt-3 space-y-2">
                        @foreach($services as $s)
                            <label class="mf-service-check block">
                                <input type="checkbox" name="services[]" value="{{ $s->id }}"
                                       @checked(in_array($s->id, old('services', $selected)))>
                                {{ $s->name }}
                            </label>
                        @endforeach
                    </div>
                </details>

                <button class="mf-btn mf-btn-primary mt-4">Save services</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>
