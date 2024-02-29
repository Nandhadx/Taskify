<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use HasFactory;

    protected $table = 'Meeting';
    public $timestamps = false;
    protected $primaryKey = 'meeting_id';
    protected $fillable = [
        'team_id',
        'people_id',
        'project_id',
        'meeting_name',
        'user_id',
        'meeting_date',
        'meeting_start_time',
        'meeting_end_time',
    ];
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
