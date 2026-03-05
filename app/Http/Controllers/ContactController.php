<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Handle contact form submission from landing page.
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'position' => 'nullable|string|max:100',
            'school'   => 'required|string|max:200',
            'email'    => 'required|email|max:150',
            'phone'    => 'nullable|string|max:20',
            'package'  => 'nullable|string|max:50',
            'message'  => 'nullable|string|max:2000',
        ]);

        // TODO: Kirim email ke tim Skoolia
        // Mail::to('hello@skoolia.id')->send(new \App\Mail\ContactMail($validated));

        // Atau simpan ke database
        // \App\Models\ContactInquiry::create($validated);

        return redirect()->route('home', '#contact')
            ->with('success', 'Terima kasih! Tim Skoolia akan segera menghubungi Anda. 🎉');
    }
}
