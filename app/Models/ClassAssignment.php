<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Fillable(['user_id','class_name','academic_year','track','room','notes'])]
class ClassAssignment extends Model {
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}