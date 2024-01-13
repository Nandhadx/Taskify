<?php
namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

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
            'sender_name' => $admin->name,
        ]);
        $chat->save();
        return response()->json(['status' => 'success']);
    }

    public function getMessages($proId)
    {
        $admin = Auth::user();
        $messages = Message::where('pro_id', $proId)
            ->orderBy('created_at', 'asc')
            ->get();
        $messages = $messages->sortBy('created_at');

        return response()->json(['messages' => $messages]);
    }

    public function sendMessageuser(Request $request)
    {
        $admin = Auth::user();
        $proId = $request->input('pro_id');
        $message = $request->input('message');

        $chat = new Message([
            'from_user_id' => $admin->id,
            'pro_id' => $proId,
            'chat_message' => $message,
            'message_status' => 'sent',
            'sender_name' => $admin->name,
        ]);
        $chat->save();
        return response()->json(['status' => 'success']);
    }

    public function getMessagesuser($proId)
    {
        $admin = Auth::user();
        $messages = Message::where('pro_id', $proId)
            ->orderBy('created_at', 'asc')
            ->get();
        $messages = $messages->sortBy('created_at');
        return response()->json(['messages' => $messages]);
    }


    public function getNewMessagesCount($proId)
    {
        $count = DB::table('chats')->where('pro_id', $proId)->count();
        return response()->json($count);
    }

}
