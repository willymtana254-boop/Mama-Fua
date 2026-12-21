<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mama Fua - Trusted help near you</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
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
                @auth
                @if (auth()->user()->role === 'client')
                    <a href="{{ route('client.bookings')}}" class="mf-btn mf-btn-secondary">My bookings</a>
                @endif
                    <a href="{{ route('dashboard') }}" class="mf-btn mf-btn-primary">My account</a>
                @else
                    <a href="{{ route('login') }}" class="mf-btn mf-btn-secondary">Log in</a>
                    <a href="{{ route('register') }}" class="mf-btn mf-btn-primary">Sign up</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mf-page">
        <section class="mf-hero">
            <div>
                <span class="mf-eyebrow"><span>●</span> Local home care</span>
                <h1>Clean home.<br>Clear mind.</h1>
                <p>Find trusted laundry and cleaning help in your neighbourhood. Simple booking, clear pricing and people you can rely on.</p>
            </div>
            <div class="mf-hero-art" aria-hidden="true">
                <div class="mf-hero-art-inner">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 11.5 12 4l9 7.5"/><path d="M5.5 10v9h13v-9"/><path d="M9 19v-6h6v6"/><path d="M16 7V4h3v5"/></svg>
                </div>
            </div>
        </section>

        <div class="mf-search-wrap">
            <form method="GET" class="mf-search">
                <input name="area" value="{{ request('area') }}" placeholder="Search by area, e.g. Mnarani" aria-label="Search area">
                <button class="mf-btn mf-btn-primary">Search</button>
            </form>
        </div>

        @if ($errors->any())
            <p class="mf-status-card">{{ $errors->first() }}</p>
        @endif

        <div class="mf-section-head">
            <div>
                <h2>Available in your area</h2>
                <p>{{ $profiles->count() }} {{ Str::plural('professional', $profiles->count()) }} found</p>
            </div>
        </div>

        <div class="mf-grid">
        @forelse ($profiles as $p)
            <section id="profile-{{ $p->id }}" class="mf-card mf-profile">
                <div class="mf-profile-top">
                    <div class="mf-profile-name">
                        <div class="mf-avatar">{{ strtoupper(substr($p->user->name, 0, 1)) }}</div>
                        <div>
                            <h3>{{ $p->user->name }}</h3>
                            <p class="mf-area">{{ $p->area }}</p>
                            @if ($p->reviews_count)
                                <p class="mf-area">  {{ number_format($p->reviews_avg_rating, 1) }} ({{  $p->reviews_count }} {{\Illuminate\Support\Str::plural('review',$p->reviews_count)}})</p>
                            @else
                                <p class="mf-area">New . no reviews yet</p>
                            @endif
                        </div>
                    </div>
                    <span class="mf-badge">Verified</span>
                </div>
                @if($p->bio)<p class="mf-bio">{{ $p->bio }}</p>@endif
                @php
                    $offered  = $p->offeredServices;
                    $tagNames = $offered->isNotEmpty()
                        ? $offered->pluck('name')
                        : collect(array_map('trim', explode(',', $p->services)));
                @endphp
                <div class="mf-tags">
                    @foreach ($tagNames as $service)
                        <span class="mf-tag">{{ $service }}</span>
                    @endforeach
                </div>

                @auth
                    @if (auth()->user()->role === 'client')
                        @php
                            $pre  = old('profile_id') == $p->id;
                            $last = auth()->user()->serviceRequests()
                                        ->where('mama_fua_profile_id', $p->id)->latest()->first();
                           $bookable = $offered->isNotEmpty() ? $offered->where('active',true)->where('price','>',0) : $services;
                        @endphp

                        @if ($last)
                            <a href="{{ route('requests.rebook', $last) }}" class="mf-btn mf-btn-soft mt-3 w-full">↻ Rebook as last time</a>
                        @endif

                        @if ($bookable->isEmpty())
                            <p class="mt-3 text-sm">Prices are not set yet. Please check back soon.</p>
                        @else
                        <form method="POST" action="{{ route('requests.store', $p) }}" class="mf-booking"
                              data-fee="{{ config('mamafua.supplies_fee') }}">
                            @csrf
                            <input type="hidden" name="profile_id" value="{{ $p->id }}">
                            <div class="mf-booking-grid">
                                <div class="mf-field-full">
                                    <p class="text-xs font-bold text-slate-500 mb-2">Choose services</p>
                                    <div class="flex flex-wrap gap-3">
                                        @foreach ($bookable as $s)
                                            <label class="mf-service-check">
                                                <input type="checkbox" name="services[]" value="{{ $s->id }}"
                                                       data-price="{{ $s->price }}"
                                                       @checked($pre && in_array($s->id, old('services', [])))>
                                                {{ $s->name }}: KES {{ number_format($s->price) }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <select name="estate" required class="mf-field" aria-label="Estate">
                                    @foreach (config('mamafua.estates') as $e)
                                        <option value="{{ $e }}" @selected($pre && old('estate') === $e)>{{ $e }}</option>
                                    @endforeach
                                </select>

                                <input name="location" placeholder="House number / court / landmark" required
                                       value="{{ $pre ? old('location') : '' }}" class="mf-field" aria-label="House or landmark">

                                <input type="url" name="location_link" placeholder="WhatsApp location link (optional)"
                                       value="{{ $pre ? old('location_link') : '' }}" class="mf-field mf-field-full" aria-label="Location link">

                                <label class="mf-service-check mf-field-full">
                                    <input type="checkbox" name="brings_supplies" value="1" @checked($pre && old('brings_supplies'))>
                                    Mama fua brings soap and supplies (+ KES {{ number_format(config('mamafua.supplies_fee')) }})
                                </label>

                                <input type="date" name="day" min="{{ now()->toDateString() }}" required class="mf-field" aria-label="Booking date">
                                <select name="time" class="mf-field" aria-label="Preferred time">
                                    <option @selected($pre && old('time') === 'Morning')>Morning</option>
                                    <option @selected($pre && old('time') === 'Afternoon')>Afternoon</option>
                                </select>

                                <textarea name="note" placeholder="Notes (optional)" class="mf-field mf-field-full" rows="2">{{ $pre ? old('note') : '' }}</textarea>

                                <p class="mf-field-full font-bold">Total: KES <span class="mf-total">0</span></p>
                                <button class="mf-btn mf-btn-primary mf-field-full">Send booking request</button>
                            </div>
                        </form>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="mf-btn mf-btn-soft mt-4 w-full">Log in to book</a>
                @endauth
            </section>
        @empty
            <div class="mf-card mf-empty mf-field-full">
                <strong class="block text-lg text-slate-700">No matches found</strong>
                <span>Try another area or check back soon.</span>
            </div>
        @endforelse
        </div>
    </main>
</div>

<script>
document.querySelectorAll('form[data-fee]').forEach(f => {
    const out = f.querySelector('.mf-total'), fee = +f.dataset.fee;
    const calc = () => {
        let t = 0;
        f.querySelectorAll('input[name="services[]"]:checked').forEach(c => t += +c.dataset.price);
        if (f.querySelector('[name=brings_supplies]').checked) t += fee;
        out.textContent = t.toLocaleString();
    };
    f.addEventListener('change', calc);
    calc();
});
</script>
</body>
</html>