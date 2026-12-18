<?php
namespace App\Model\Controller;

use App\Http\Controllers\Controller;
use App\Models\ServicesRequest;
use Illuminate\Http\Request;

class MamaFuaController extends Controller
{
    public function dashboard(Request $request)
    {
        $profile= $request->user()->mamaFuaProfile;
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
}