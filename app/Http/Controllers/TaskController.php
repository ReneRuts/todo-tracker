<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in([...array_keys(Task::STATUSES), 'open'])],
            'priority' => ['nullable', 'integer', 'between:1,4'],
            'due' => ['nullable', Rule::in(['overdue', 'week', 'none'])],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer'],
            'labels' => ['nullable', 'array'],
            'labels.*' => ['integer'],
        ]);

        $filtering = collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty();

        $openCount = ['tasks as open_tasks_count' => fn ($query) => $query->where('status', '!=', 'done')];

        $labels = $user->labels()->withCount($openCount)->orderBy('name')->get();
        $categories = $user->categories()->withCount($openCount)->orderBy('name')->get();

        $stats = [
            'open' => $user->tasks()->where('status', '!=', 'done')->count(),
            'in_progress' => $user->tasks()->where('status', 'in_progress')->count(),
            'overdue' => $user->tasks()->where('status', '!=', 'done')->whereDate('due_date', '<', today())->count(),
            'week' => $user->tasks()->where('status', '!=', 'done')
                ->whereDate('due_date', '>=', today())
                ->whereDate('due_date', '<=', today()->addDays(7))
                ->count(),
            'done' => $user->tasks()->where('status', 'done')->count(),
        ];

        $data = compact('labels', 'categories', 'stats', 'filtering');

        if ($filtering) {
            // Filtered: flat list of every matching task (including subtasks).
            $data['tasks'] = $user->tasks()
                ->with(['labels', 'category', 'parent'])
                ->withCount(['attachments', 'children'])
                ->when($filters['q'] ?? null, fn ($query, $value) => $query->where(
                    fn ($query) => $query->where('title', 'like', "%{$value}%")
                        ->orWhere('next_step', 'like', "%{$value}%")
                        ->orWhere('description', 'like', "%{$value}%")
                ))
                ->when($filters['status'] ?? null, fn ($query, $value) => $value === 'open'
                    ? $query->where('status', '!=', 'done')
                    : $query->where('status', $value))
                ->when($filters['priority'] ?? null, fn ($query, $value) => $query->where('priority', $value))
                ->when($filters['due'] ?? null, fn ($query, $value) => match ($value) {
                    'overdue' => $query->where('status', '!=', 'done')->whereDate('due_date', '<', today()),
                    'week' => $query->whereDate('due_date', '>=', today())->whereDate('due_date', '<=', today()->addDays(7)),
                    'none' => $query->whereNull('due_date'),
                })
                ->when($filters['categories'] ?? null, fn ($query, $value) => $query->whereIn('category_id', $value))
                ->when($filters['labels'] ?? null, fn ($query, $value) => $query->whereHas(
                    'labels', fn ($query) => $query->whereIn('labels.id', $value)
                ))
                ->ordered()
                ->get();
        } else {
            // Not filtered: the full tree of tasks and subtasks.
            $all = $this->allTasks($request);
            $data['roots'] = $all->whereNull('parent_id');
            $data['byParent'] = $all->whereNotNull('parent_id')->groupBy('parent_id');
        }

        return view('tasks.index', $data);
    }

    public function create(Request $request): View
    {
        $parent = $request->user()->tasks()->find($request->integer('parent'));

        $task = new Task([
            'status' => 'todo',
            'priority' => 2,
            'parent_id' => $parent?->id,
            'category_id' => $parent?->category_id, // a subtask starts in its parent's category
        ]);

        return view('tasks.create', $this->formData($request, $task));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $this->persist($request, new Task, $data);

        return redirect()->route('tasks.index')->with('status', 'Taak toegevoegd.');
    }

    public function edit(Request $request, Task $task): View
    {
        Gate::authorize('manage', $task);

        $task->load(['labels', 'attachments']);

        $byParent = $this->allTasks($request)->whereNotNull('parent_id')->groupBy('parent_id');

        return view('tasks.edit', $this->formData($request, $task) + [
            'byParent' => $byParent,
            'subtasks' => $byParent->get($task->id, collect()),
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        Gate::authorize('manage', $task);

        $data = $this->validated($request, $task);

        $this->persist($request, $task, $data);

        return redirect()->route('tasks.index')->with('status', 'Taak opgeslagen.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('manage', $task);

        $task->deleteWithFiles();

        return redirect()->route('tasks.index')->with('status', 'Taak (en subtaken) verwijderd.');
    }

    /** Check a task off, or undo it. */
    public function toggle(Task $task): RedirectResponse
    {
        Gate::authorize('manage', $task);

        $wasDone = $task->status === 'done';

        $task->update([
            'status' => $wasDone ? 'todo' : 'done',
            'completed_at' => $wasDone ? null : now(),
        ]);

        return back();
    }

    private function allTasks(Request $request)
    {
        return $request->user()->tasks()
            ->with(['labels', 'category'])
            ->withCount('attachments')
            ->ordered()
            ->get();
    }

    /** Number of in-progress tasks, not counting the given task. */
    private function inProgressCount(Request $request, ?Task $except = null): int
    {
        return $request->user()->tasks()
            ->where('status', 'in_progress')
            ->when($except?->exists, fn ($query) => $query->where('id', '!=', $except->id))
            ->count();
    }

    private function formData(Request $request, Task $task): array
    {
        $excluded = $task->exists ? [$task->id, ...$task->descendantIds()] : [];

        return [
            'task' => $task,
            'labels' => $request->user()->labels()->orderBy('name')->get(),
            'categories' => $request->user()->categories()->orderBy('name')->pluck('name', 'id'),
            'parents' => $request->user()->tasks()->whereNotIn('id', $excluded)->orderBy('title')->pluck('title', 'id'),
            'otherInProgress' => $this->inProgressCount($request, $task),
        ];
    }

    private function validated(Request $request, ?Task $task = null): array
    {
        $userId = $request->user()->id;

        $parentRules = ['nullable', Rule::exists('tasks', 'id')->where('user_id', $userId)];

        if ($task?->exists) {
            // A task can't become a subtask of itself or of one of its own subtasks.
            $parentRules[] = Rule::notIn([$task->id, ...$task->descendantIds()]);
        }

        $dueRules = ['nullable', 'date'];

        if ($request->filled('target_date') && $request->filled('due_date')) {
            $dueRules[] = 'after_or_equal:target_date';
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'next_step' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(array_keys(Task::STATUSES))],
            'priority' => ['required', 'integer', 'between:1,4'],
            'target_date' => ['nullable', 'date'],
            'due_date' => $dueRules,
            'reminder_days' => ['nullable', 'integer', Rule::in([Task::NO_REMINDER, ...array_keys(Task::REMINDER_DAYS)])],
            'parent_id' => $parentRules,
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', $userId)],
            'labels' => ['nullable', 'array'],
            'labels.*' => ['integer', Rule::exists('labels', 'id')->where('user_id', $userId)],
            'new_label' => ['nullable', 'string', 'max:50'],
            'new_label_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'attachments' => ['nullable', 'array', 'max:10'],
            'attachments.*' => ['file', 'max:10240'],
        ]);

        // Hard limit on tasks in progress (the form asks for 3 confirmations before sending override_limit).
        $becomesInProgress = $data['status'] === 'in_progress' && $task?->status !== 'in_progress';

        if ($becomesInProgress && ! $request->boolean('override_limit')) {
            $others = $this->inProgressCount($request, $task);

            if ($others >= Task::IN_PROGRESS_MAX) {
                throw ValidationException::withMessages([
                    'status' => "Je hebt al {$others} taken in progress (maximum ".Task::IN_PROGRESS_MAX.'). Rond er eerst een af of bevestig bewust.',
                ]);
            }
        }

        return $data;
    }

    private function persist(Request $request, Task $task, array $data): void
    {
        $user = $request->user();

        $task->fill(Arr::only($data, [
            'parent_id', 'category_id', 'title', 'next_step', 'description',
            'status', 'priority', 'target_date', 'due_date', 'reminder_days',
        ]));

        // A changed deadline or reminder setting should be able to send a new reminder.
        if ($task->isDirty(['due_date', 'reminder_days'])) {
            $task->reminded_at = null;
        }
        $task->user_id = $user->id;
        $task->completed_at = $task->status === 'done' ? ($task->completed_at ?? now()) : null;
        $task->save();

        $labelIds = collect($data['labels'] ?? [])->map(fn ($id) => (int) $id);

        if (filled($data['new_label'] ?? null)) {
            $label = $user->labels()->firstOrCreate(
                ['name' => trim($data['new_label'])],
                ['color' => $data['new_label_color'] ?? '#6366f1'],
            );
            $labelIds->push($label->id);
        }

        $task->labels()->sync($labelIds->unique()->all());

        foreach ($request->file('attachments', []) as $file) {
            $name = $file->getClientOriginalName();
            $mime = $file->getClientMimeType();
            $size = $file->getSize();

            $task->attachments()->create([
                'user_id' => $user->id,
                'original_name' => $name,
                'path' => $file->store("attachments/{$user->id}"),
                'mime_type' => $mime,
                'size' => $size,
            ]);
        }
    }
}
