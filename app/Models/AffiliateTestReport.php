<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateTestReport extends Model
{
    use HasFactory;
      protected $fillable = [
        'user_id',
        'module_id',
        'total_questions',
        'correct_answers',
        'score',
        'status',
    ];
}
