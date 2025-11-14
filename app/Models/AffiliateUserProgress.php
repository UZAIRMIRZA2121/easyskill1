<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateUserProgress extends Model
{
      use HasFactory;

    protected $table = 'affiliate_user_progress';

    protected $fillable = ['user_id', 'module_id', 'last_video_id', 'mcq_completed', 'completed_at'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function module() {
        return $this->belongsTo(AffiliateModule::class, 'module_id');
    }

    public function lastVideo() {
        return $this->belongsTo(AffiliateVideo::class, 'last_video_id');
    }
}
