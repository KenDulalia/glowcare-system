<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function login(): View
    {
        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $loginData = $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Please enter the admin password.',
        ]);

        if (! hash_equals(config('admin.password'), $loginData['password'])) {
            return back()
                ->withErrors(['password' => 'The admin password is incorrect.'])
                ->onlyInput();
        }

        $request->session()->put('admin_authenticated', true);

        return redirect('/bookings')->with('success', 'You are now logged in.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_authenticated');

        return redirect('/admin/login')->with('success', 'You have been logged out.');
    }
}
