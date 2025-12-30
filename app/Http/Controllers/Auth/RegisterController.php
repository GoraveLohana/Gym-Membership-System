<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showAdminRegisterForm()
    {
        return view('auth.admin.register');
    }

    public function showMemberRegisterForm()
    {
        return view('auth.member.register');
    }

    public function adminRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'g-recaptcha-response' => 'required',
        ]);

        // Verify reCAPTCHA
        $recaptcha = new \ReCaptcha\ReCaptcha(config('services.recaptcha.secret'));
        $response = $recaptcha->verify($request->input('g-recaptcha-response'), $request->ip());
        
        if (!$response->isSuccess()) {
            return back()->withErrors(['recaptcha' => 'reCAPTCHA verification failed.'])->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'phone' => $request->phone,
            'status' => 'active',
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard');
    }

    public function memberRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'g-recaptcha-response' => 'required',
        ]);

        // Verify reCAPTCHA
        $recaptcha = new \ReCaptcha\ReCaptcha(config('services.recaptcha.secret'));
        $response = $recaptcha->verify($request->input('g-recaptcha-response'), $request->ip());
        
        if (!$response->isSuccess()) {
            return back()->withErrors(['recaptcha' => 'reCAPTCHA verification failed.'])->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'member',
            'phone' => $request->phone,
            'status' => 'active',
        ]);

        Auth::login($user);

        return redirect()->route('member.dashboard');
    }
}
