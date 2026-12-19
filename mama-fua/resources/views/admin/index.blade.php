<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="veiwport" content="width=device-width, initial-scale=1">
    <title>Admin</title>
    @vite([ 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-sky-50 text-slate-800">
<main class="max-w-2xl mx-auto p-4 space-y-4">
  <h1 class="text-2xl font-bold">Mama fua approvals</h1>

  @foreach ($profiles as $p)
    <div class="bg-white rounded-2xl p-4 shadow">
      <p class="font-bold">{{ $p->user->name }} <span class="text-sm font-normal">({{ $p->status }})</span></p>
      <p class="text-sm">{{ $p->user->email }}. {{ $p->phone }} .{{ $p->area }} </P>
      <p class="text-sm">{{ $p->services }} </p>
      <form method="POST" action="{{ route('admin.status', $p) }}" class="mt-2 flex gap-2">
        @csrf @method('PATCH')
        <button name="status" value="approved" class="bg-green-600 text-white px-3 py-1 rounded-full">Approve</button>
        <button name="status" value="rejected" class="bg-red-600 text-white px-3 py-1 rounded-full">Reject</button>
        <button name="status" value="suspended" class="bg-slate-500 text-white px-3 py-1 rounded-full">Suspend</button>
      </form>
    </div>
  @endforeach  

  <form method="POST" action="{{ route('logout') }}">@csrf<button class="underline">Log out</button></form>
</main>
</body>
</html>