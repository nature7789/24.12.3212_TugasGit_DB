<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SocialiteController extends Controller
{
    public function redirect()
    {
        session()->regenerate();
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // LOGIKA SUPERADMIN: Siapapun yang login Google dipaksa jadi Admin
            $role = 'admin';

            $user = User::updateOrCreate(
                ['email' => $googleUser->email],
                [
                    'name'       => $googleUser->name,
                    'google_id'  => $googleUser->id,
                    'password'   => null,
                    'role'       => $role,
                ]
            );

            Auth::login($user);

            // Dijamin langsung masuk Dashboard Admin, bukan halaman depan
            return redirect()->route('admin.dashboard');

        } catch (Throwable $e) {
            return redirect()->route('admin.login')->with('error', 'Gagal login Google: ' . get_class($e));
        }
    }
}