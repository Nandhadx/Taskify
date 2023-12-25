<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;
    protected $table = 'teams';

    public static function getteambyadmin($folderId, $userId)
    {
        return self::select('folder_id', 'user_id', 'name')
            ->where('folder_id', $folderId)
            ->where('user_id', $userId)
            ->get();
    }
}
