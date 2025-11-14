<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Freelancer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'contact_no',
        'highest_qualification',
        'resume_link',
        'project_link',
        'skills',
        'favorite_course',
        'reason_for_favorite_course',
        'status'

    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
