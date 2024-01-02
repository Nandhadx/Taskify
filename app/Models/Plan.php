<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;
    protected $table = 'plans';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'project_count',
        'team_count',
        'users_count',
        'folder_count',
    ];
}
