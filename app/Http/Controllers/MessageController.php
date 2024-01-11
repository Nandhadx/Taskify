<?php
namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        return view('chatdemo');
    }

    public function sendMessage(Request $request)
    {
        $user = Auth::user();
        $message = $request->input('message');

        $newMessage = new Message();
        $newMessage->from_user_id = $user->id;
        $newMessage->chat_message = $message;
        $newMessage->save();

        event(new \App\Events\ChatEvent($user->name, $message));

        return response()->json(['status' => 'Message sent!']);
    }
}
