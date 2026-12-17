<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Label extends Model
{
    /** Extra labels every new account starts with (categories are separate). */
    public const DEFAULTS = [
        ['name' => 'Financieel', 'color' => '#16a34a'],
        ['name' => 'Thuis', 'color' => '#f97316'],
    ];

    protected $fillable = ['name', 'color'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class);
    }
}
