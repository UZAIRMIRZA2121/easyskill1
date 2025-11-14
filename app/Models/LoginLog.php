<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    use HasFactory;
    protected $table = 'login_logs';

    public $timestamps = false; // Since you don't have created_at/updated_at

    protected $fillable = [
        'user_id',
        'ip_address',
        'device',
        'platform',
        'address_data',
        'browser',
        'latitude',
        'longitude',
        'logged_in_at',
  
    ];

    // Optional: if you want to cast timestamp
    protected $casts = [
        'logged_in_at' => 'datetime',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
