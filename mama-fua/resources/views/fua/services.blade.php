<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My services - Mama Fua</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="mf-shell">
    <main class="mf-page">
        <section class="mf-welcome">
            <div>
                <h1>My services</h1>
                <p>Select the services you want to offer.</p>
            </div>
            <a href="{{ route('fua.dashboard') }}" class="mf-btn mf-btn-secondary">Back to dashboard</a>
        </section>

        @if (session('status'))
            <p class="mf-status-card">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('fua.services.save') }}" class="mf-card mf-booking">
            @csrf
            @method('PUT')

            <div class="flex flex-wrap gap-3">
                @forelse ($services as $service)
                    <label class="mf-service-check">
                        <input type="checkbox" name="services[]" value="{{ $service->id }}"
                               @checked(in_array($service->id, $selected))>
                        {{ $service->name }} - KES {{ number_format($service->price) }}
                    </label>
                @empty
                    <p>No active services are available yet.</p>
                @endforelse
            </div>

            @error('services')
                <p class="mf-status-card">{{ $message }}</p>
            @enderror

            @if ($services->isNotEmpty())
                <button type="submit" class="mf-btn mf-btn-primary mt-4">Save services</button>
            @endif
        </form>
    </main>
</div>
</body>
</html>
