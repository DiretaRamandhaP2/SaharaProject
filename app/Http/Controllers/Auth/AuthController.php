<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function ShowLogin()
    {
        return view('pages.auth.login');
    }

    public function login(Request $request)
    {
        // return $request->all();
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            // dd(auth()->user());
            $role = auth()->user()->role;

            // Mapping role ke route
            $redirectRoutes = [
                'public'   => 'public.dashboard',
                'admin_faskes' => 'admin-faskes.dashboard',
                'nakes'        => 'admin-faskes.dashboard',
                'super_admin'  => 'super-admin.dashboard', // pastikan route ini ada
            ];

            if (isset($redirectRoutes[$role])) {
                return redirect()->route($redirectRoutes[$role]);
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }


    public function Register(Request $request)
    {
        $validatedData = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'identification_number' => ['required', 'string', 'max:255', 'unique:users'],
            'date_of_birth' => ['required', 'date'],
            'address' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user = \App\Models\User::create([
            'full_name' => $validatedData['full_name'],
            'identification_number' => $validatedData['identification_number'],
            'date_of_birth' => $validatedData['date_of_birth'],
            'address' => $validatedData['address'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
        ]);

        auth()->login($user);

        return redirect('/dashboard');
    }

    public function Logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
