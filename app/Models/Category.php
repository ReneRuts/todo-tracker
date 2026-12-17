<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** Categories every new account starts with (taken from the original Excel list). */
    public const DEFAULTS = [
        ['name' => 'Werk', 'color' => '#2563eb'],
        ['name' => 'Privé', 'color' => '#f59e0b'],
        ['name' => 'Administratie', 'color' => '#7c3aed'],
        ['name' => 'Gezondheid', 'color' => '#e11d48'],
        ['name' => 'Opruimen', 'color' => '#0d9488'],
    ];

    protected $fillable = ['name', 'color'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
