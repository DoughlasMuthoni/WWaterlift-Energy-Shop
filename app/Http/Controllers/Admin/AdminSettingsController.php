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
            'footer_address'  => ['nullable', 'string', 'max:255'],
            'footer_phone'    => ['nullable', 'string', 'max:50'],
            'footer_email'    => ['nullable', 'email', 'max:255'],
            'footer_tagline'  => ['nullable', 'string', 'max:255'],
            'whatsapp_number'    => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'contact_hours'      => ['nullable', 'string', 'max:150'],
            'contact_maps_embed' => ['nullable', 'string', 'max:2000'],
        ]);

        SiteSetting::set($request->only(
            'footer_address', 'footer_phone', 'footer_email', 'footer_tagline',
            'whatsapp_number', 'contact_hours', 'contact_maps_embed'
        ));

        return back()->with('success', 'Site settings saved.')->with('active_tab', 'site');
    }

    public function updatePolicies(Request $request): RedirectResponse
    {
        $request->validate([
            'shipping_policy_content' => ['nullable', 'string'],
            'refund_policy_content'   => ['nullable', 'string'],
            'return_policy_content'   => ['nullable', 'string'],
        ]);

        SiteSetting::set($request->only(
            'shipping_policy_content',
            'refund_policy_content',
            'return_policy_content'
        ));

        return back()->with('success', 'Policies saved.')->with('active_tab', 'policies');
    }

    public function updateSocial(Request $request): RedirectResponse
    {
        $request->validate([
            'social_facebook'  => ['nullable', 'url', 'max:500'],
            'social_instagram' => ['nullable', 'url', 'max:500'],
            'social_tiktok'    => ['nullable', 'url', 'max:500'],
            'social_linkedin'  => ['nullable', 'url', 'max:500'],
            'social_x'         => ['nullable', 'url', 'max:500'],
        ]);

        SiteSetting::set($request->only(
            'social_facebook', 'social_instagram', 'social_tiktok', 'social_linkedin', 'social_x'
        ));

        return back()->with('success', 'Social media links saved.')->with('active_tab', 'social');
    }

    public function updatePromo(Request $request): RedirectResponse
    {
        $request->validate([
            'promo_banner_text'       => ['nullable', 'string', 'max:255'],
            'promo_banner_bg'         => ['nullable', 'string', 'max:7'],
            'promo_banner_link'       => ['nullable', 'url', 'max:500'],
            'promo_banner_link_label' => ['nullable', 'string', 'max:50'],
            'promo_banner_expires_at' => ['nullable', 'date'],
        ]);

        SiteSetting::set([
            'promo_banner_enabled'    => (bool) $request->input('promo_banner_enabled', false),
            'promo_banner_text'       => $request->input('promo_banner_text', ''),
            'promo_banner_bg'         => $request->input('promo_banner_bg', '#ee7f23'),
            'promo_banner_link'       => $request->input('promo_banner_link', ''),
            'promo_banner_link_label' => $request->input('promo_banner_link_label', ''),
            'promo_banner_expires_at' => $request->input('promo_banner_expires_at', ''),
        ]);

        return back()->with('success', 'Promotion banner saved.')->with('active_tab', 'promo');
    }
}
