<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My requests - Mama Fua</title>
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
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="mf-btn mf-btn-secondary">Log out</button></form>
            </div>
        </div>
    </nav>

    <main class="mf-page mf-dashboard">
        <aside class="mf-sidebar">
            <a href="{{ route('fua.dashboard') }}" class="mf-sidebar-link active">My bookings</a>
            <a href="{{ route('fua.services') }}" class="mf-sidebar-link">My services</a>
            <a href="{{ route('profile.edit') }}" class="mf-sidebar-link">Profile</a>
        </aside>

        <div class="mf-content">
            <section class="mf-welcome">
                @if (session('status'))
                    <p class="mf-status-card">{{ session('status') }} </p>
                @endif
                <div>
                    <h1>Hello, {{ auth()->user()->name }}</h1>
                    <p>Here is what is happening with your bookings.</p>
                </div>
                <span class="mf-badge">{{ ucfirst($profile->status) }}</span>
            </section>

            @if ($profile->status === 'pending')
                <p class="mf-status-card">Your account is <strong>pending</strong>. You will appear to clients once the admin approves you.</p>
            @elseif ($profile->status === 'rejected')
                <p class="mf-status-card">Your application was <strong>rejected</strong>.
                    @if ($profile->reject_reason) Reason: {{ $profile->reject_reason }} @endif
                </p>
            @elseif ($profile->status === 'suspended')
                <p class="mf-status-card">Your account is <strong>suspended</strong>. Please contact the admin.</p>
            @endif

            <div class="mf-section-head">
                <h2>Recent requests</h2>
                <p>{{ $requests->count() }} total</p>
            </div>

            @forelse ($requests as $r)
                <article class="mf-card mf-request">
                    <div class="mf-request-top">
                        <div>
                            <h3>{{ $r->client->name }}</h3>
                            <p class="mf-request-meta">{{ $r->day->format('D d M') }} · {{ $r->time }}</p>
                        </div>
                        <span class="mf-badge">{{ ucfirst($r->status) }}</span>
                    </div>

                    <div class="mt-4 grid sm:grid-cols-2 gap-3 text-sm">
                        <p><span class="block text-xs font-bold text-slate-400">Services</span>{{ $r->services }}</p>
                        <p><span class="block text-xs font-bold text-slate-400">Total</span>KES {{ number_format($r->total) }}</p>
                        <p>
                            <span class="block text-xs font-bold text-slate-400">Location</span>
                            {{ $r->estate }}, {{ $r->location }}
                            @if ($r->location_link)
                                <br><a href="{{ $r->location_link }}" target="_blank" rel="noopener" class="underline">Open location</a>
                            @endif
                        </p>
                        <p>
                            <span class="block text-xs font-bold text-slate-400">Soap and supplies</span>
                            {{ $r->brings_supplies ? 'You bring them' : 'Client provides them' }}
                        </p>
                    </div>

                    @if ($r->note)<p class="mf-bio">“{{ $r->note }}”</p>@endif

                    <form method="POST" action="{{ route('fua.requests.update', $r) }}" class="mf-request-actions">
                        @csrf @method('PATCH')
                        <button name="status" value="accepted" class="mf-btn mf-btn-success">Accept</button>
                        <button name="status" value="done" class="mf-btn mf-btn-primary">Mark done</button>
                        <button name="status" value="cancelled" class="mf-btn mf-btn-danger">Cancel</button>
                    </form>
                </article>
            @empty
                <div class="mf-card mf-empty">No booking requests yet.</div>
            @endforelse
        </div>
    </main>
</div>
</body>
</html>