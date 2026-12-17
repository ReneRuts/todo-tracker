<?php

namespace App\Http\Controllers;

use App\Mail\TestMail;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        return view('settings.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reminder_days' => ['required', 'integer', Rule::in(array_keys(Task::REMINDER_DAYS))],
        ]);

        $request->user()->update([
            'reminders_enabled' => $request->boolean('reminders_enabled'),
            'reminder_days' => $data['reminder_days'],
            'weekly_overview' => $request->boolean('weekly_overview'),
        ]);

        return back()->with('status', 'Instellingen opgeslagen.');
    }

    public function testMail(Request $request): RedirectResponse
    {
        try {
            Mail::to($request->user())->send(new TestMail($request->user()));
        } catch (Throwable $e) {
            return back()->withErrors(['mail' => 'Versturen mislukt: '.$e->getMessage()]);
        }

        return back()->with('status', 'Testmail verstuurd naar '.$request->user()->email.'.');
    }
}
