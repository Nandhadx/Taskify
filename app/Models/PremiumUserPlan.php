<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PremiumUserPlan extends Model
{
    use HasFactory;
    protected $table = 'premiumuserplan';
    public $timestamps = false;
    protected $fillable = [
        'user_id',
        'plan_details',
        'project_count',
        'team_count',
        'users_count',
        'folder_count',
        'people_count',
        'visitor_count',
    ];
}
