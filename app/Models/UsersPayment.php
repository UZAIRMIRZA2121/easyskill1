<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsersPayment extends Model
{
    use HasFactory;

    protected $table = 'users_payments';

    protected $fillable = [
        'user_id',
        'current_package_id',
        'new_package_id',
        'amount',
        'is_update',
        'coupon_id',
        'note',
    ];

    // Relationships (if needed)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
