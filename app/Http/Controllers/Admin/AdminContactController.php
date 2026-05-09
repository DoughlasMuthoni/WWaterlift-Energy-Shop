<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;

class AdminContactController extends Controller
{
    public function index()
    {
        $contacts = ContactSubmission::latest()->paginate(25);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function markRead(ContactSubmission $contact)
    {
        $contact->update(['is_read' => !$contact->is_read]);
        return back();
    }
}
