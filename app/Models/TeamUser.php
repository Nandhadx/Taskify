<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamUser extends Model
{
    protected $table = 'team_user';
    use HasFactory;
    public static function getteam($first, $second)
    {
        return self::select('user_id')
            ->where('team_id', $first)
            ->where('admin_id', $second)
            ->get();
    }
}
