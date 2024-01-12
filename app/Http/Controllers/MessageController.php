<?php
namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function sendMessage(Request $request)
    {
        $admin = Auth::user();
        $proId = $request->input('pro_id');
        $message = $request->input('message');

        $chat = new Message([
            'from_user_id' => $admin->id,
            'pro_id' => $proId,
            'chat_message' => $message,
            'message_status' => 'sent',
        ]);
        $chat->save();
        return response()->json(['status' => 'success']);
    }

    public function getMessages($proId)
{
    $admin = Auth::user();
    $receivedMessages = Message::where('pro_id', $proId)
        ->where('to_user_id', $admin->id)
        ->orderBy('created_at', 'asc')
        ->get();
    $sentMessages = Message::where('pro_id', $proId)
        ->where('from_user_id', $admin->id)
        ->orderBy('created_at', 'asc')
        ->get();
    $messages = $receivedMessages->merge($sentMessages);
    $messages = $messages->sortBy('created_at');

    return response()->json(['messages' => $messages]);
}


}
