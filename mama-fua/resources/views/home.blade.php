<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mama Fau</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-sky-50 text-slate-800">
<header class="bg-blue-700 text-white p-6 text-center rounded-b-3xl">
   <h1 class="text-4xl font-bold">Mama Fua</h1>
   <p>Find a trusted mama fua near you.</p>
   <div class="mt-3 space-x-2">
    @auth
    <a href="{{ route('dashboard') }}" class="bg-yellow-400 text-slate-900 px-4 py-1 rounded-full font-bold">My account</a>
    @else
        <a href="{{ route('login') }}" class="bg-white text-slate-900 px-4 py-1 rounded-full font-bold">Log in</a>
        <a href="{{ route('register')}}" class="bg-yellow-400 text-slate-900 px-4 py-1 rounded-full font-bold">Sign up</a>
   @endauth
   </div>
</header>

<main class="max-w-xl mx-auto p-4 space-y-4">
    <form method="GET" class="flex gap-2">
      <input name="area" value="{{ request('area')}}" placeholder="Search your area,e.g. Mnarani" class="flex-1 rounded-lg border p-2">
      <button class="bg-blue-700 text-white px-4 rounded-lg">Search</button>      
    </form>

@if ($errors->any())
   <p class="text-red-600">{{$errors->first()}}</p>
@endif

@forelse ($profiles as $p)
<section class="bg-white rounded-2xl p-4 shadow">
    <h2 class="text-xl font-bold">{{ $p->user->name }}</h2>
    <p class="text-sm">{{ $p->area }} &middot; {{ $p->services }}</p>
    @if($p->bio)<p class="mt-1">{{ $p->bio }}</p>@endif

    @auth
      @if (auth()->user()->role === 'client')
       <form method="POST" action="{{ route('requests.store',$p) }}" class="mt-3 space-y-2">
            @csrf
            @foreach (array_map('trim',explode(',',$p->services)) as $s)
            <label class="block"><input type="checkbox" name="services[]" value="{{ $s }}">{{ $s}}</label>
            @endforeach
            <select name="size" class="w-full rounded border p-2"><option value="small">Small</option><option value="medium" selected>Medium</option><option value="large">Large</option></select>
            <input type="date" name="day" min="{{ now()->toDateString()}}"required class="w-full rounded border p-2">
            <select name="time" class="w-full rounded border p-2"><option>Morning</option><option>Afternoon</option></select>
            <input name="location" placeholder="Estate and house number" required class="w-full rounded border p-2">
            <textarea name="note" placeholder="Notes (optonal)" class="w-full rounded border p-2"></textarea>
            <button class="w-full bg-blue-700 text-white py-2 rounded-full font-bold">Send on WhatsApp</button>
       </form>
      @endif
    @else
     <a href="{{ route('login')}}" class="inline-block mt-3 text-blue-700 font-bold">Log in to book</a>
    @endauth
</section>
@empty
   <p>No mama fua found in that area yet.</p>
@endforelse
</main>
</body>