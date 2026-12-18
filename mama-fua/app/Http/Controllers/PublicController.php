<?php
namespace App\Http\Controllers;

use App\Models\MamaFuaProfile;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $profiles= MamaFuaProfile::approved()
        ->with('user')
        ->when($request->area, fn($q, $a)=> $q->where('area','like',"%$a%"))
        ->get();
    
        return view('home',compact('profiles'));
    }
}