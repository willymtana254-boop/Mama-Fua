<?php
namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ServiceRequest;
use App\Support\Sms;
use Illuminate\Http\Request;

class ClientBookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->serviceRequest()
            ->with('mamaFua.user', 'review')
            ->latest()
            ->get();

        return view('client.bookings',compact('bookings'));
    }

    public function cancel(Request $request,ServiceRequest $serviceRequest)
    {
        abort_unless($serviceRequest->client_id === $request->user()->id, 403);

        if (!in_array($serviceRequest->status, ['new', 'accepted'])) {
            return back()->withErrors(['cancel' => 'This booking can no longer be cancelled.']);
        }

        $serviceRequest->update(['status' => 'cancelled']);

        Sms::send($serviceRequest->mamaFua->whatsappNumber(),
            "{$request->user()->name} cancelled the booking for {$serviceRequest->day->format('D d M')}.");

        return back()->with('status','Booking cancelled.');    
    }

    public function review(Request $request,ServiceRequest $serviceRequest)
    {
        abort_unless($serviceRequest->client_id === $request->user()->id, 403);

        if ($serviceRequest->status !== 'done') {
            return back()->withErrors(['review' => 'You can reviewa booking once it is marked done.']);
        }
        if($serviceRequest->review()->exists()) {
            return back()->withErrors(['review' => 'You already reviewed this booking.']);
        }

        $data = $request->validate([
            'rating' =>  'required|integer|between:1,5',
            'comment'=>  'nullable|string|max:500',
        ]);

        Review::create($data + [
            'service_request_id'  => $serviceRequest->id,
            'client_id'           => $request->user()->id,
            'mama_fua_profile_id' => $serviceRequest->mama_fua_profile_id,
        ]);

        return back()->with('status', 'Thank you for your review.');
    }
}