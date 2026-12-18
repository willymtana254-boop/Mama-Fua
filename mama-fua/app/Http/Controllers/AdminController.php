<?php
namespace App\Http\Controllers;

use App\Models\MamaFuaProfile;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $profiles = MamaFuaProfile::with('user')->orderByRaw("status = 'pending' desc")->latest()->get();

        return view('admin.index',compact('profiles'));
    }
    public function setStatus(Request $request,MamaFuaProfile $profile)
    {
        $profile->update($request->validdate(['status'=> 'required|in:approved,rejected,suspended']));

        return back();

    }
}