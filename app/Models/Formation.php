<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formation extends Model
{
    protected $fillable = [
        'title',
        'description',
        'duration',
        'price',
        'image',
        'formateur_id',
    ];

    public function formateur(): BelongsTo
    {
        return $this->belongsTo(Formateur::class);
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }
}