<?php
namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class MamaFuaController extends Controller
{
    public function dashboard(Request $request)
    {
        $profile= $request->user()->mamaFuaProfile;
        $profile->loadAvg('reviews','rating')->loadCount('reviews');
        $requests = $profile->requests()->with('client')->latest()->get();

        return view('fua.dashboard', compact('profile','requests'));
    }
    
    public function updateRequest(Request $request,ServiceRequest $serviceRequest)
    {
        // she can only changeher own requests
        abort_unless($serviceRequest->mama_fua_profile_id === $request->user()->mamaFuaProfile->id,403);

        $serviceRequest->update($request->validate(['status' => 'required|in:accepted,done,cancelled']));

        return back();
    }
    // "My services": pick from the admin's list
    public function services(Request $request)
    {
        $profile = $request->user()->mamaFuaProfile;
        $services = Service::where('active',true)->orderBy('name')->get();
        $selected = $profile->offeredServices()->pluck('services.id')->all();

        return view('fua.services', compact('profile', 'services','selected'));
    }

    public function saveServices(Request $request)
    {
        $data = $request->validate([
            'services'   => 'required|array|min:1',
            'services.*' => 'exists:services,id',
        ]);

        $profile = $request->user()->mamaFuaProfile;
        $profile->offeredServices()->sync($data['services']);

        // keep the readable text column in step(the admin page and old code still read it)
        $profile->update([
            'services' => Service::WhereIn('id', $data['services'])->pluck('name')->join(','),
        ]);

        return redirect()->route('fua.dashboard')->with('status', 'Your services were updated.');
    }
}