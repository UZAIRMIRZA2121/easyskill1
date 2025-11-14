<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KycVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'id_card_name',
        'id_card_number',
        'dob',
        'gender',
        'city',
        'post_code',
        'state',
        'address',
        'id_card_front',
        'id_card_back',
        'status',
        'note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
