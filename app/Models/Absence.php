<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absence extends Model
{
    protected $fillable = [
        'user_id',
        'academic_year',
        'class_name',
        'date',
        'time_slot',
        'subject',
        'status',
        'justification_reason',
        'attachment_path',
        'justified_by',
        'justified_at',
        'comments',
    ];

    protected function casts(): array
    {
        return [
            'date'         => 'date',
            'justified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function justifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'justified_by');
    }
}
