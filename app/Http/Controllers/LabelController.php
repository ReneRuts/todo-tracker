<?php

namespace App\Http\Controllers;

use App\Models\Label;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LabelController extends Controller
{
    public function index(Request $request): View
    {
        $labels = $request->user()->labels()->withCount('tasks')->orderBy('name')->get();

        return view('labels.index', compact('labels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('create', $this->rules($request));

        $request->user()->labels()->create($data);

        return back()->with('status', 'Label toegevoegd.');
    }

    public function update(Request $request, Label $label): RedirectResponse
    {
        Gate::authorize('manage', $label);

        $data = $request->validateWithBag('label-'.$label->id, $this->rules($request, $label));

        $label->update($data);

        return back()->with('status', 'Label opgeslagen.');
    }

    public function destroy(Label $label): RedirectResponse
    {
        Gate::authorize('manage', $label);

        $label->delete();

        return back()->with('status', 'Label verwijderd.');
    }

    private function rules(Request $request, ?Label $label = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('labels', 'name')
                    ->where('user_id', $request->user()->id)
                    ->ignore($label?->id),
            ],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ];
    }
}
