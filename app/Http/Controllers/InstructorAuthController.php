<?php

namespace App\Http\Controllers;

use App\Models\ClassInstructor;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class InstructorAuthController extends Controller
{
    public function login()
    {
        if (Auth::guard('instructor')->check()) {
            return redirect('/admin');
        }

        return view('login');
    }

    public function redirect()
    {
        return Socialite::driver('google')
            ->stateless()
            ->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->user();

        $instructor = ClassInstructor::where('email', $googleUser->getEmail())->first();

        if (! $instructor) {
            return redirect()->route('login')
                ->with('error', 'Email tidak terdaftar sebagai instructor.');
        }

        Auth::guard('instructor')->login($instructor, true);

        return redirect('/admin');
    }
}
