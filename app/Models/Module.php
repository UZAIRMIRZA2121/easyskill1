<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
       use HasFactory;

    protected $table = 'modules';

    protected $fillable = ['title', 'description', 'order'];

    public function videos() {
        return $this->hasMany(AffiliateVideo::class, 'module_id')->orderBy('order');
    }

    public function mcqs() {
        return $this->hasMany(AffiliateMcq::class, 'module_id');
    }
}
