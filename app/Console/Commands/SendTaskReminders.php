<?php

namespace App\Console\Commands;

use App\Mail\TaskReminderMail;
use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendTaskReminders extends Command
{
    protected $signature = 'tasks:send-reminders';

    protected $description = 'Mail users about tasks whose reminder moment has arrived (plus their overdue tasks)';

    public function handle(): int
    {
        foreach (User::where('reminders_enabled', true)->get() as $user) {
            $open = $user->tasks()
                ->with(['category'])
                ->where('status', '!=', 'done')
                ->whereNotNull('due_date')
                ->get();

            // Tasks whose reminder moment has arrived and that were not mailed yet.
            $due = $open->filter(function (Task $task) use ($user) {
                $days = $task->reminderDaysFor($user);

                return $task->reminded_at === null
                    && $days !== null
                    && $task->due_date->lte(today()->addDays($days));
            })->sortBy('due_date')->values();

            if ($due->isEmpty()) {
                continue;
            }

            $overdue = $open
                ->filter(fn (Task $task) => $task->due_date->lt(today()))
                ->reject(fn (Task $task) => $due->contains('id', $task->id))
                ->sortBy('due_date')
                ->values();

            try {
                Mail::to($user)->send(new TaskReminderMail($user, $due, $overdue));
            } catch (Throwable $e) {
                report($e);
                $this->error("Mail to {$user->email} failed: {$e->getMessage()}");

                continue; // not marked as sent, so the next run tries again
            }

            Task::whereIn('id', $due->modelKeys())->update(['reminded_at' => now()]);

            $this->info("Reminder sent to {$user->email} ({$due->count()} due, {$overdue->count()} overdue).");
        }

        return Command::SUCCESS;
    }
}
