<?php
namespace App\Http\Controllers;

use App\Models\MamaFuaProfile;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Support\Sms;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class ClientRequestController extends Controller
{
    public function store(Request $request,MamaFuaProfile $profile)
    {
        abort_unless($profile->status === 'approved',404);

        $data = $request->validate([
            'services' => 'required|array|min:1',
            'services.*'=> 'integer',
            'size'      => 'required|in:small,medium,large',
            'day'       =>  'required|date|after_or_equal:today',
            'time'      =>  'required|in:Morning,Afternoon',
            'location'  =>  'required|string|max:255',
            'note'      =>  'nullable|string|max:500',
            'estate'    =>  ['required',Rule::in(config('mamafua.estates'))],
            'location_link' => 'nullable|url|max:500' ,
            'brings_supplies' =>'nullable|boolean' ,
        ]);

        $offeredIds = $profile->offeredServices()->pluck('services.id');

        $services = Service::whereIn('id',$data['services'])
            ->where('active',true)
            ->where('price','>',0)
            ->when($offeredIds->isNotEmpty(), fn ($q) => $q->whereIn('id', $offeredIds))
            ->get();
        if ($services->isEmpty()) {
            return back()->withErrors(['services'=> 'pick at least one available service.'])->withInput();
        }

        $supplies = $request->boolean('brings_supplies');
        $total = $services->sum('price') + ($supplies ? (int) config('mamafua.supplies_fee') : 0);
        $names = $services->pluck('name')->join(',');

        ServiceRequest::create([
            'client_id'           => $request->user()->id,
            'mama_fua_profile_id' => $profile->id,
            'size'                => $data['size'],
            'services'            => $names,
            'service_ids'         => $services->pluck('id')->all(),
            'estate'              => $data['estate'],
            'location'            => $data['location'],
            'location_link'       => $data['location_link'] ?? null,
            'brings_supplies'     => $supplies,
            'total'               => $total,
            'day'                 => $data['day'],
            'time'                => $data['time'],
            'note'                => $data['note'] ?? null,            
        ]);

        $lines = array_filter([
            "Hello {$profile->user->name}, I,d like to book.",
            "Services: {$names}",
            "Total: KES " . number_format($total),
            $supplies ? "Please bring soap and supplies." : "I will provide soap and supplies.",
            "Name: {$request->user()->name}",
            "Estate:{$data['estate']}",
            "House: {$data['location']}",
            !empty($data['location_link']) ? "Location:  {$data['location_link']}" : null,
            "when: {$data['day']}, {$data['time']}",
            !empty($data['note']) ? "Note:  {$data['note']}" : null,
        ]);

        Sms::send('+' . $profile->whatsappNumber(),
            "New booking from {$request->user()->name}: {$names}, {$data['day']} {$data['time']},{$data['estate']}. Total KES" . number_format($total) .". Check your dashboard.");

        return redirect()->away("https://wa.me/{$profile->whatsappNumber()}?text=" . rawurlencode(implode("\n",$lines)));
    }
 
    // "Rebook favourite": send the client back to the form, pre-filled('day left empty)
    public function rebook(Request $request, ServiceRequest $serviceRequest)
    {
        abort_unless($serviceRequest->client_id === $request->user()->id,403);

        return redirect(route('home') .  '#profile-' . $serviceRequest->mama_fua_profile_id)->withInput([
            'profile_id'      => $serviceRequest->mama_fua_profile_id,
            'services'        => $serviceRequest->service_ids ?? [],
            'estate'          => $serviceRequest ->estate,
            'location'        => $serviceRequest ->location,
            'location_link'   => $serviceRequest ->location_link,
            'brings_supplies' => $serviceRequest ->brings_supplies,
            'time'            => $serviceRequest ->time,
            'note'            => $serviceRequest ->note,

        ]);

    } 
}