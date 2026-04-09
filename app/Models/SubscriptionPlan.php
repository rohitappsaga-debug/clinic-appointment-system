<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'price', 'interval', 'features', 'is_active'];

    protected $casts = [
        'features' => 'json',
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
