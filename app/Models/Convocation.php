<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Convocation extends Model
{
    protected $fillable = [
        'user_id',
        'group_name',
        'exam_session',
        'exam_location',
        'modules',
    ];

    protected function casts(): array
    {
        return [
            'modules' => 'array',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
