<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProjectWorker;
class Project extends Model
{
    use HasFactory;


    public static function getProjectsByFolderAndUser($folderId, $userId)
    {
        return self::select('folder_id', 'user_id', 'name')
            ->where('folder_id', $folderId)
            ->where('user_id', $userId)
            ->get();
    }





}
