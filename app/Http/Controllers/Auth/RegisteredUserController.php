<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255', // Add validation for middle_name
            'surname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'mobile_number' => 'required|string|max:15',
            'username' => 'required|string|max:255|unique:users',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[0-9]/', // must contain number
            ],
        ]);
        $user = User::create([
            'first_name'     => $request->first_name,
            'middle_name'    => $request->middle_name ?? '', // Provide default if not set
            'surname'        => $request->surname,
            'email'          => $request->email,
            'mobile_number'  => $request->mobile_number,
            'username'       => $request->username,
            'password'       => Hash::make($request->password),
        ]);

        // Optionally, trigger registration event and login
        // event(new Registered($user));

        // Auth::login($user);

        // return redirect(route('login', absolute: false));
        return redirect()->back()->with('success', 'Registration successful');
    }
}
