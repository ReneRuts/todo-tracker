<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = $request->user()->categories()->withCount('tasks')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('create', $this->rules($request));

        $request->user()->categories()->create($data);

        return back()->with('status', 'Categorie toegevoegd.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        Gate::authorize('manage', $category);

        $data = $request->validateWithBag('category-'.$category->id, $this->rules($request, $category));

        $category->update($data);

        return back()->with('status', 'Categorie opgeslagen.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('manage', $category);

        $category->delete();

        return back()->with('status', 'Categorie verwijderd.');
    }

    private function rules(Request $request, ?Category $category = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('categories', 'name')
                    ->where('user_id', $request->user()->id)
                    ->ignore($category?->id),
            ],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ];
    }
}
