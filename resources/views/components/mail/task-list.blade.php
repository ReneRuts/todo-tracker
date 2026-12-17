@props(['heading', 'tasks', 'color' => '#2f6be8', 'empty' => null])

@if ($tasks->isNotEmpty() || $empty)
    <h2 style="margin:24px 0 8px;font-size:15px;color:{{ $color }};">{{ $heading }} ({{ $tasks->count() }})</h2>

    @if ($tasks->isEmpty())
        <p style="margin:0;font-size:14px;color:#55657f;">{{ $empty }}</p>
    @else
        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;">
            @foreach ($tasks as $task)
                <tr>
                    <td style="padding:9px 0;border-top:2px solid #b7d6ea;font-size:14px;">
                        <a href="{{ route('tasks.edit', $task) }}" style="color:#14233b;font-weight:bold;text-decoration:none;">{{ $task->title }}</a>
                        <div style="margin-top:2px;font-size:12px;color:#55657f;">
                            @if ($task->status === 'done')
                                Afgerond: {{ $task->completed_at?->format('d/m/Y') }}
                            @else
                                Deadline: {{ $task->due_date?->format('d/m/Y') }}
                            @endif
                            @if ($task->category)
                                &middot; {{ $task->category->name }}
                            @endif
                            &middot; {{ \App\Models\Task::PRIORITIES[$task->priority] ?? '' }}
                        </div>
                        @if ($task->next_step)
                            <div style="margin-top:2px;font-size:12px;color:#14233b;">Volgende stap: {{ $task->next_step }}</div>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
@endif
