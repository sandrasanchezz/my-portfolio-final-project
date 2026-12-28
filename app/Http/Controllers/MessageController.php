<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        Message::create($request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]));
        return back();
    }

    public function index()
    {
        return Inertia::render('Inbox', ['messages' => Message::orderByDesc('id')->get()]);
    }

    public function read(Message $message)
    {
        $message->read_at = now();
        $message->save();
        return back();
    }
}
