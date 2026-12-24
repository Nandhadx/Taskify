<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PremiumUser extends Model
{
    use HasFactory;
    protected $table = 'premium_users';
    // public $timestamps = false;
    protected $fillable = [
        'user_id',
        'buyed_plan_id',
        'expires_at',

    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            $query->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        });
    }
}
