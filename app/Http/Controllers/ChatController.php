<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function getMessages()
    {
        $messages = Message::latest()->get();
        return view('partials.messages', compact('messages'));
    }

    public function sendMessage(Request $request)
    {
        $message = new Message();
        $message->content = $request->input('message');
        $message->save();

        return response()->json(['status' => 'success']);
    }
}
