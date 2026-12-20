<?php
namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function index()
    {
        return view('admin.services',['services'=> Service::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Service::create($request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
        ]));

        return back();
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate(['price' => 'required|integer|min:0']);
        $service->update($data + ['active'=> $request->boolean('active')]);

        return back();
    }
}