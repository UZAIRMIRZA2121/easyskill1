<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateMcq extends Model
{
       use HasFactory;

    protected $table = 'affiliate_mcqs';

    protected $fillable = ['module_id', 'question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option'];

    public function module() {
        return $this->belongsTo(Module::class, 'module_id');
    }
}
