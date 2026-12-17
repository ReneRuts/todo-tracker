<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Task extends Model
{
    public const STATUSES = [
        'todo' => 'Niet gestart',
        'in_progress' => 'In progress',
        'done' => 'Klaar',
        'on_hold' => 'On hold',
    ];

    /** Recommended maximum of tasks in progress (warning above this). */
    public const IN_PROGRESS_WARN = 3;

    /** Hard maximum of tasks in progress (blocked unless overridden). */
    public const IN_PROGRESS_MAX = 5;

    public const PRIORITIES = [
        1 => 'Laag',
        2 => 'Normaal',
        3 => 'Hoog',
        4 => 'Dringend',
    ];

    /** Choices for "remind me X days before the deadline". */
    public const REMINDER_DAYS = [
        0 => 'Op de dag zelf',
        1 => '1 dag vooraf',
        2 => '2 dagen vooraf',
        3 => '3 dagen vooraf',
        5 => '5 dagen vooraf',
        7 => '1 week vooraf',
    ];

    /** Stored in tasks.reminder_days when a task should never send a reminder. */
    public const NO_REMINDER = -1;

    protected $fillable = [
        'parent_id', 'category_id', 'title', 'next_step', 'description', 'status', 'priority',
        'target_date', 'due_date', 'completed_at', 'reminder_days',
    ];

    protected function casts(): array
    {
        return [
            'priority' => 'integer',
            'reminder_days' => 'integer',
            'reminded_at' => 'datetime',
            'target_date' => 'date',
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'parent_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Task::class, 'parent_id');
    }

    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(Label::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    /** Open tasks first, then by deadline (empty last), priority and title. */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderByRaw("status = 'done'")
            ->orderByRaw('due_date is null')
            ->orderBy('due_date')
            ->orderByDesc('priority')
            ->orderBy('title');
    }

    /** Days before the deadline to send a reminder, or null when this task has none. */
    public function reminderDaysFor(User $user): ?int
    {
        if ($this->reminder_days === self::NO_REMINDER) {
            return null;
        }

        return $this->reminder_days ?? $user->reminder_days;
    }

    /** IDs of all subtasks, at any depth. */
    public function descendantIds(): array
    {
        $ids = [];
        $queue = [$this->id];

        while ($queue) {
            $queue = static::whereIn('parent_id', $queue)->pluck('id')->all();
            $ids = array_merge($ids, $queue);
        }

        return $ids;
    }

    /** Deletes this task, its subtasks and all their uploaded files. */
    public function deleteWithFiles(): void
    {
        foreach ($this->children as $child) {
            $child->deleteWithFiles();
        }

        foreach ($this->attachments as $attachment) {
            Storage::delete($attachment->path);
        }

        $this->delete();
    }
}
