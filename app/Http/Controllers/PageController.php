<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PageController extends Controller
{
    public function index()
    {

        $text = 'Hello World';

        return Inertia::render('Index', [

            'test' => $text

        ]);
    }

    public function show(string $page, Request $request)
    {

        $messages = Message::with('user')->where('page', $page)->orderBy('id', 'DESC')->get();

        return Inertia::render('Show', [
            'page' => $page,
            'messages' => $messages,
        ]);
    }


    public function storeMessage(Request $request)
    {
        $validated = $request->validate([
            'page'    => 'required|string',
            'message' => 'required|string|max:1000',
        ]);

        $message = new Message();
        $message->page = $validated['page'];
        $message->user_id = Auth::id();
        $message->message = $validated['message'];
        $message->save();

        return redirect()->back();
    }
}
