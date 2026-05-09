<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\SiteSetting;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminSettingsController extends Controller
{
    public function index(): View
    {
        return view('admin.settings', [
            'user' => Auth::user(),
            'site' => SiteSetting::all(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function updateSite(Request $request): RedirectResponse
    {
        $request->validate([
            'footer_address' => ['nullable', 'string', 'max:255'],
            'footer_phone'   => ['nullable', 'string', 'max:50'],
            'footer_email'   => ['nullable', 'email', 'max:255'],
            'footer_tagline' => ['nullable', 'string', 'max:255'],
        ]);

        SiteSetting::set($request->only('footer_address', 'footer_phone', 'footer_email', 'footer_tagline'));

        return back()->with('success', 'Site settings saved.')->with('active_tab', 'site');
    }
}
