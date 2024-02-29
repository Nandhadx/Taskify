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
        'plan_name',
        'plan_description',
        'project_count',
        'team_count',
        'users_count',
        'folder_count',
        'people_count',
        'visitor_count'
    ];
}
