<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    protected $table = 'chats';
    public $timestamps = false;
    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'pro_id',
        'chat_message',
        'message_status',
        'created_at',
        'updated_at',
        'sender_name',
        'receive_name',
    ];

}
