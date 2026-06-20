<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id', 'first_name', 'last_name', 'first_name_ar', 'last_name_ar',
    'cin', 'massar_code', 'birth_date', 'birth_place', 'phone',
    'address', 'city', 'guardian_name', 'guardian_cin', 'guardian_phone',
    'guardian_relation', 'previous_school', 'bac_year', 'bac_grade', 'chosen_track'
])]
class StudentProfile extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(EnrollmentApplication::class);
    }

    public function activeApplication(): HasOne
    {
        return $this->hasOne(EnrollmentApplication::class)->latestOfMany();
    }
}
