<?php
namespace App\Http\Controllers;

use App\Models\MamaFuaProfile;
use App\Models\Service;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $profiles= MamaFuaProfile::approved()
        ->with('user','offeredServices')
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->when($request->area, fn($q, $a)=> $q->where('area','like',"%$a%"))
        ->get();
        
        // only services the admin has priced and left active
        $services= Service::where('active', true)->where('price','>',0)->orderBy('name')->get();

        return view('home',compact('profiles','services'));
    }
}