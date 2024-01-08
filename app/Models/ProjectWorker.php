<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectWorker extends Model
{
    use HasFactory;

    protected $table = 'project_workers';
    public $timestamps = false;

    public function workers($projectid, $adminid)
    {
        return self::select('user_id','Accept')
            ->where('project_id', $projectid)
            ->where('admin_id', $adminid)
            ->get();
    }
}
