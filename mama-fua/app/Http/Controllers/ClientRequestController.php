<?php
namespace App\Models\MamaFuaprofile;

use App\Models\MamaFuaProfile;
use App\Models\ServiceRequest;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ClientRequestController extends Controller
{
    public function store(Request $request,MamaFuaProfile $profile)
    {
        abort_unless($profile->status === 'approved',404);

        $data = $request->validate([
            'services' => 'required|array|min:1',
            'services.*'=> 'string',
            'size'      => 'required|in:small,Medium,Large',
            'day'       =>  'required|date|after_or_equal:today',
            'time'      =>  'required|in:Morning,Afternoon',
            'location'  =>  'required|string|max:255',
            'note'      =>  'nullable|string|max:500',
        ]);

        $data['services'] = implode(',',$data['services']);

        $req = ServiceRequest::create($data + [
            'client_id'            => $request->user()->id,
            'mama_fua_profile_id'  => $profile->id,
        ]);

        $text = "Hello {$profile->user->name},I'd like to book.\n"
              . "Services: {$req->services} ({$req->size})\n"
              . "Name:  {$request->user()->name}\n"
              . "Location:{$req->location}\n"
              . "When:  {$req->day->format('Y-m-d')},{$req->time}"
              .($req->note ? "\nNote:{$req->note}": '');
            
        // request is saved;now open WhatsApp with her number
        return redirect()->away("https://wa.me/{$profile->whatsappNumber()}?text=".rawaurlencode($text));
    }   
} 