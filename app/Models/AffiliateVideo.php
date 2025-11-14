<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateVideo extends Model
{
      use HasFactory;

    protected $table = 'affiliate_videos'; // custom table name

    protected $fillable = ['module_id', 'title', 'url', 'duration', 'order'];

    public function module() {
        return $this->belongsTo(Module::class, 'module_id');
    }
}
