<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\SiteSetting;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPolicyController extends Controller
{
    public function index(): View
    {
        return view('admin.policies.index', [
            'site' => SiteSetting::all(),
        ]);
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $allowed = ['shipping_policy_content', 'refund_policy_content', 'return_policy_content'];

        if (!in_array($key, $allowed)) {
            abort(404);
        }

        $request->validate([
            'content' => ['nullable', 'string'],
        ]);

        SiteSetting::set([$key => $request->input('content', '')]);

        return back()->with('success', 'Policy saved successfully.');
    }
}
