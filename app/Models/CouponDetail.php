<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponDetail extends Model
{
    use HasFactory;
  
    protected $fillable = [
        'coupon_id',
        'package_id',
        'buyer_package_id',
        'price',
    ];

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function buyerPackage()
    {
        return $this->belongsTo(Package::class, 'buyer_package_id');
    }
}
