<?php

namespace App\Http\Controllers\Auth;
use App\Models\Service;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MamaFuaProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;



class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $services = Service::where('active',true)->orderBy('name')->get();

        return view('auth.register',compact('services'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['sometimes', 'nullable', Rule::in(['client','mama_fua'])],
            'phone'    => ['required_if:role,mama_fua', 'nullable','string','max:20'],
            'area'     => ['required_if:role,mama_fua', 'nullable','string','max:100'],
            'services' => ['required_if:role,mama_fua', 'nullable','array','min:1'],
            'services.*'=>['sometimes', 'exists:services,id'],
            'id_photo' => ['required_if:role,mama_fua', 'nullable','image','max:4096'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->input('role', 'client'),
        ]);
        
        if($user->role === 'mama_fua') {
            $ids= $request->input('services',[]);

            $profile =  MamaFuaProfile::create([
               'user_id'  => $user->id,
               'phone'    => $request->phone,
               'area'     => $request->area,
               'services' => Service::whereIn('id',$ids)->orderBy('name')->pluck('name')->join(','),
               'id_photo' => $request->file('id_photo')->store('ids','local'),
           ]);

           $profile->offeredServices()->sync($ids);
        }

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
