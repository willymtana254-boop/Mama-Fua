<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Approvals - Mama Fua</title>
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
                <a href="{{ route('admin.services') }}" class="mf-btn mf-btn-secondary">Manage prices</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="mf-btn mf-btn-secondary">Log out</button></form>
            </div>
        </div>
    </nav>

    <main class="mf-page">
        <section class="mf-welcome">
            <div>
                <h1>Mama fua approvals</h1>
                <p>Review applications and manage provider access.</p>
            </div>
            <span class="mf-badge">{{ $profiles->count() }} {{ \Illuminate\Support\Str::plural('application', $profiles->count()) }}</span>
        </section>

        @error('reason')
            <p class="mt-4 rounded-lg bg-red-100 p-3 text-red-700">{{ $message }}</p>
        @enderror

        <div class="mf-grid mt-5">
            @forelse ($profiles as $p)
                <article class="mf-card mf-profile">
                    <div class="mf-profile-top">
                        <div class="mf-profile-name">
                            <div class="mf-avatar">{{ strtoupper(substr($p->user->name, 0, 1)) }}</div>
                            <div>
                                <h3>{{ $p->user->name }}</h3>
                                <p class="mf-area">{{ $p->area }}</p>
                            </div>
                        </div>
                        <span class="mf-badge">{{ ucfirst($p->status) }}</span>
                    </div>

                    <div class="mf-bio">
                        <p>{{ $p->user->email }}</p>
                        <p>{{ $p->phone }}</p>
                        @if ($p->id_photo)
                            <p><a href="{{ route('admin.id', $p) }}" target="_blank" class="underline">View ID photo</a></p>
                        @else
                            <p>No ID photo uploaded</p>
                        @endif
                        @if ($p->reject_reason)
                            <p class="text-red-600">Rejected: {{ $p->reject_reason }}</p>
                        @endif
                    </div>

                    <div class="mf-tags">
                        @foreach (array_map('trim', explode(',', $p->services)) as $service)
                            <span class="mf-tag">{{ $service }}</span>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('admin.status', $p) }}" class="mf-request-actions">
                        @csrf @method('PATCH')
                        <input name="reason" placeholder="Reason (needed to reject)"
                               class="w-full rounded-lg border p-2 mb-2">
                        <button name="status" value="approved" class="mf-btn mf-btn-success">Approve</button>
                        <button name="status" value="rejected" class="mf-btn mf-btn-danger">Reject</button>
                        <button name="status" value="suspended" class="mf-btn mf-btn-neutral">Suspend</button>
                    </form>
                </article>
            @empty
                <p>No applications yet.</p>
            @endforelse
        </div>
    </main>
</div>
</body>
</html>