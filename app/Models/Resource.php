<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Resource extends Model
{
    protected $fillable = ['lesson_id', 'title', 'type', 'path'];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /** Adresse pour ouvrir la ressource : l'URL pour un lien, le fichier stocké sinon */
    public function getUrlAttribute(): string
    {
        return $this->type === 'lien' ? $this->path : Storage::url($this->path);
    }
}
