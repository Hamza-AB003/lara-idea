<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        // Add rate limiting (ai improvements)
        // if (
        //     method_exists($this, 'hasTooManyLoginAttempts') &&
        //     $this->hasTooManyLoginAttempts($request)
        // ) {
        //     $this->fireLockoutEvent($request);
        //     return $this->sendLockoutResponse($request);
        // }
        $attributes = $request->validate([
            'email' => ['required', 'email', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);
        if (! Auth::attempt($attributes)) {
            // failed
            return back()
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->withErrors(['password' => 'We were unable to authenticate using the provided credentials.'])
                ->withInput($request->only('email'));
        }
        // succeded
        $request->session()->regenerate();

        return redirect()->intended(route('idea.index'))->with('success', 'You are now logged in.');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();  // Add this
        $request->session()->regenerateToken();  // Add this for CSRF protection

        return redirect('/');
    }
}
