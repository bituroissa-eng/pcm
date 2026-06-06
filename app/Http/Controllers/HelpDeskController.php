<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HelpDeskTicket;

class HelpDeskController extends Controller
{
    public function create()
    {
        $tickets = HelpDeskTicket::where('user_id', auth()->id())->latest()->get();
        return view('helpdesk.create', compact('tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        HelpDeskTicket::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'open',
        ]);

        return back()->with('success', 'Your message has been sent to the Super Admin. We will get back to you shortly!');
    }
}
