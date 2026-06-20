<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id','document_type','purpose','delivery_mode','copies','status','admin_notes','ready_at'])]
class DocumentRequest extends Model
{
    protected function casts(): array
    {
        return ['ready_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}