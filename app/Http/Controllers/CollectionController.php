<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollectionController extends Controller {

    public function index() {
        $collections = Collection::where('user_id', Auth::id())
            ->with('trainings')
            ->latest()
            ->get();

        return view('collections.index', compact('collections'));
    }

    public function create() {
        $trainings = Training::where('user_id', Auth::id())->get();
        return view('collections.create', compact('trainings'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string',
            'trainings' => 'nullable|array',
            'trainings.*' => 'exists:trainings,id',
        ]);

        $collection = new Collection($validated);
        $collection->user_id = Auth::id();
        $collection->save();

        if ($request->has('trainings')) {
            $collection->trainings()->attach($request->trainings);
        }

        return redirect()->route('collections.index');
    }

    public function edit(Collection $collection) {
        if ($collection->user_id !== Auth::id()) {
            abort(403);
        }

        $trainings = Training::where('user_id', Auth::id())->get();
        return view('collections.edit', compact('collection', 'trainings'));
    }

    public function update(Request $request, Collection $collection) {
        if ($collection->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string',
            'trainings' => 'nullable|array',
        ]);

        $collection->update($validated);
        $collection->trainings()->sync($request->trainings ?? []);

        return redirect()->route('collections.index')
            ->with('success', 'Collection updated successfully!');
    }

    public function destroy(Collection $collection) {
        if ($collection->user_id !== Auth::id()) {
            abort(403);
        }

        $collection->trainings()->detach();
        $collection->delete();

        return redirect()->route('collections.index')
            ->with('success', 'Collection deleted successfully!');
    }
}