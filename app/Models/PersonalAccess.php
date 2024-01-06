<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalAccess extends Model
{
    use HasFactory;

    protected $table = 'personal_access';
    public $timestamps = false;
}
