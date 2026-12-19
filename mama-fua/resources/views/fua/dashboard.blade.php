<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My requests</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-sky-50 text-slate-800">
<main class="max-w-xl mx-auto p-4 space-y-4">
    <h1 class="text-2xl font-bold">Hello {{ auth()->user()->name}}</h1>

    @if ($profile->status !== 'approved')
      <p class="bg-yellow-100 p-3 rounded-lg">Your account is <b>{{ $profile->status }}</b>.You will appear to clients once the admin approves you.</p>
    @endif 

    @forelse ( $requests as $r)
    <div class="bg-white rounded-2xl p-4 shadow">
      <p class="font-bold">{{ $r->client->name }} . {{ $r->day->format('D d M') }}, {{ $r ->time }}</p>
      <p>{{ $r->services }} ({{ $r->size }})</p>
      <p>   {{ $r->location }}</p>
      @if ($r->note)<p class="italic">{{ $r->note}}</p>@endif
      <p class="text-sm">Status: <b>{{ $r->status }}</b></p>
      <form method="POST" action="{{ route('fua.requests.update',$r) }}" class="mt-2 flex gap-2">
        @csrf @method('PATCH')
        <button name="status" value="accepted" class="bg-blue-700 text-white px-3 py-1 rounded-full">Accept</button>
        <button name="status" value="done" class="bg-green-600 text-white px-3 py-1 rounded-full">Done</button>
        <button name="status" value="cancelled" class="bg-slate-400 text-white px-3 py-1 rounded-full">Cancel</button>
      </form>
    </div>
    @empty
    <p>No requests yet.</p>
    @endforelse

    <form method="POST" action="{{ route('logout') }}">@csrf<button class="underline">Log out</button></form>
</main>
</body>
</html>
