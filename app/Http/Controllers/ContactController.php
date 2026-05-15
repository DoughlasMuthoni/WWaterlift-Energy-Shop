<?php

namespace App\Http\Controllers;

use App\Mail\ContactNotification;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $site = \App\Helpers\SiteSetting::all();
        return view('pages.contact', compact('site'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $submission = ContactSubmission::create($validated);

        Mail::to(env('ADMIN_EMAIL'))
            ->queue(new ContactNotification($submission));

        return back()->with('success', 'Thank you — we will be in touch shortly.');
    }
}
