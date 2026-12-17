<?php

namespace App\Console\Commands;

use App\Mail\WeeklyOverviewMail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendWeeklyOverview extends Command
{
    protected $signature = 'tasks:send-weekly-overview';

    protected $description = 'Mail opted-in users the tasks they finished this week and the deadlines of next week';

    public function handle(): int
    {
        // A week runs from Monday 00:00 to Sunday 23:59, even though the mail goes out on Sunday at 17:00.
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $nextStart = $weekEnd->copy()->addDay()->startOfDay();
        $nextEnd = $nextStart->copy()->endOfWeek();

        foreach (User::where('weekly_overview', true)->get() as $user) {
            $done = $user->tasks()->with('category')
                ->where('status', 'done')
                ->whereBetween('completed_at', [$weekStart, $weekEnd])
                ->orderBy('completed_at')
                ->get();

            $upcoming = $user->tasks()->with('category')
                ->where('status', '!=', 'done')
                ->whereBetween('due_date', [$nextStart->toDateString(), $nextEnd->toDateString()])
                ->ordered()
                ->get();

            if ($done->isEmpty() && $upcoming->isEmpty()) {
                continue;
            }

            try {
                Mail::to($user)->send(new WeeklyOverviewMail($user, $done, $upcoming));
                $this->info("Weekly overview sent to {$user->email}.");
            } catch (Throwable $e) {
                report($e);
                $this->error("Mail to {$user->email} failed: {$e->getMessage()}");
            }
        }

        return Command::SUCCESS;
    }
}
