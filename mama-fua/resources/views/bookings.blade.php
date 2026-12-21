<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My bookings- Mama Fua </title>
    @vite(['resources/css/app.css',resources/js/app.js'])
</head>
<body>
<div class="mf-shell">
    <nav class="mf-nav">
        <div class="mf-nav-inner">
            <a href="{{ route('home') }}" class="mf-band">Mama Fua</a>
            <div class="mf-nav-actions">
                <a href="{{ route('home') }}" class="mf-btn mf-btn-secondary">Find a mama fua</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="mf-btn mf-btn-secondary">Log out</button></form>
            </div>
        </div>
    </nav>

    <main class="mf-page">
        <section class="mf-welcome">
            <div>
                <h1>My bookings</h1>
                <p>Follow your requests and rate the once it is done.</p>
            </div>
            <span class="mf-badge">{{ $bookings->count() }} {{ \Illuminate\Support\Str::plural('booking', $bookings->count()) }}</span>
        </section>

        @if (session('status'))
            <p class="mf-status-card">{{ session('status') }}</p>
        @endif
        @if ($errors<any())
            <p class="mf-status-card">{{ $errors->first() }}</p>
        @endif

        <div class="mf-grid mt-5">
            @forelse ($booking as $b)
               <article class="mf-card mf-request">
                  <div class="mf-request-top">
                      <div>
                          <h3>{{ $b->mamaFua->user->name }}</h3>
                          <p class="mf-request-meta"> {{ $b->day->format('D d M') }} .{{ $b->time }}</p>
                      </div>
                      <span class="mf-badge">{{ ucfirst($b->status) }}</span>
                  </div>

                  <div class="mt-4 grid sm:grid-cols-2 gap-3 text-sm">
                      <p><span class="block text-xs font-bold text-slate-400">Services</span>{{ $b->services }}</p>
                      <p><span class="block text-xs font-bold text-slate-400">Total</span>KES {{ number_format($b->total) }}</p>
                      <p><span class="block text-xs font-bold text-slate-400">Location</span>{{ $b-estate }}, {{ $b->location }}</p>
                  </div>

                  {{-- cancel while still open --}}
                  @if (in_array($b->status,['new','accepted']))
                      <form method="POST" action="{{ route('client.bookings.cancel', $b) }}" class="mf-request-actions"
                            onsubmit="return confirm('Cancel.bookings?' )">
                           @csrf @method('PATCH')
                           <button class="mf-btn mf-btn-danger">Cancel booking</button>
                        </form>
                  @endif

                  {{--after the job is done: rebook, then review --}}
                  @if ($b->status === 'done')
                      <a href={{ route('requests.rebook', $b) }}" class="mf-btn mf-btn-soft mt-3">  Book again</a>
                      
                      @if ($b->review)
                          <p> class ="mt-3 font-bold">
                             Your rating:{{ str_repeat(' ',$b->review->rating) }}{{ str_repeat(' ',5-$b->review->rating) }}
                          </p>
                          @if ($b->review->comment)<p class="mf-bio">"{{ $b->review->comment}}"</p> @endif
                       @else
                          <form method="POST" action="{{ route('client.bookings.review',$b) }}"  class="mt-4 space-y-2">
                              @csrf 
                              <p class="text-xs font-bold text-slate-500">Rate {{ $b->mamaFua->user->name }}</p>
                              <div class="flex flex-wrap gap-3">
                                  @foreach ([5 => 'Excellent',4 => 'Good', 3 => 'Okay',2 => 'Poor', 1 => 'Bad'] as $n => $label)
                                      <label class="mf-service-check">
                                          <input type="radio" name="rating" value="{{ $n }}" required>
                                          {{ str_repeat(' ',$n) }} {{ $label }}
                                      </label>
                                   @endforeach
                              </div>
                              <textarea name="comment" rows="2" placeholder="Comment (optional)" class="mf-field mf-field-full"></textarea>
                              <button class="mf-btn mf-btn-primary">Submit review</button>
                          </form>
                        @endif
                    @endif
               </article>
            @empty
                <div class="mf-card mf-empty">
                    You have no bookings yet. <a href="{{ route('home') }}" class="underline">Find a mama fua</a>. 
                </div>
            @endforelse
        </div>
    </main>
</div>
</body>
</html>