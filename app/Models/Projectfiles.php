<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projectfiles extends Model
{
    use HasFactory;


    protected $table = 'attachment';
    public $timestamps = false;

    protected $fillable = [
        'project_attachment',
    ];


    public static function getAttachmentsByAdminAndProject($adminId, $projectId)
    {
        return self::where('admin_id', $adminId)
            ->where('project_id', $projectId)
            ->get();
    }
}
