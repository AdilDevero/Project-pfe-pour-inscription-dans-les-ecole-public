<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    protected $fillable = [
        'user_id',
        'semestre',
        'annee',
        'numero_module',
        'element_pedagogique',
        'note_ss1',
        'note_ss2',
        'resultat',
        'note_finale',
        'pts_jury',
        'is_header',
        'reclamation_status',
        'note_trouvee',
        'reponse',
    ];

    protected function casts(): array
    {
        return ['is_header' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
