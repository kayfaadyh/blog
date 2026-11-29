<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Jobs\SendContactNotification;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:100',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|min:10',
        ]);

        Contact::create($validated);
        $contact = Contact::create($validated);

        // Kirim proses notifikasi ke antrean (background job)
        SendContactNotification::dispatch($contact);

return back()->with('success', 'Pesan berhasil dikirim. Terima kasih!');
    }
}