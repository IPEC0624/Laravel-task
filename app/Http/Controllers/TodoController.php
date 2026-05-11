<?php

namespace App\Http\Controllers;

use App\Models\TodoItem;
use App\Models\Training;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller {

    public function index() {
        $todos = TodoItem::where('user_id', Auth::id())
            ->with('training')
            ->whereDate('date', now())
            ->get();

        return view('todo.index', compact('todos'));
    }

    public function store(Request $request) {
        $request->validate([
            'training_id' => 'required|exists:trainings,id',
        ]);

        TodoItem::create([
            'user_id' => Auth::id(),
            'training_id' => $request->training_id,
            'date' => now(),
            'completed' => false,
        ]);

        return back()->with('success', '追加しました');
    }

    public function storeCollection(Request $request) {
        $request->validate([
            'collection_id' => 'required|exists:collections,id',
        ]);

        $collection = Collection::where('user_id', Auth::id())
            ->with('trainings')
            ->findOrFail($request->collection_id);

        foreach ($collection->trainings as $training) {
            TodoItem::create([
                'user_id' => Auth::id(),
                'training_id' => $training->id,
                'date' => now(),
                'completed' => false,
            ]);
        }

        return back()->with('success', "'{$collection->title}' をリストに追加しました！");
    }

    public function destroy(TodoItem $todoItem) {
        if ($todoItem->user_id === Auth::id()) {
            $todoItem->delete();
        }
        return back();
    }

    public function toggle(TodoItem $todoItem) {
        if ($todoItem->user_id !== Auth::id()) {
            abort(403);
        }

        $todoItem->update([
            'completed' => !$todoItem->completed
        ]);
        return back();
    }

    public function completeAll() {
        TodoItem::where('user_id', Auth::id())
            ->whereDate('date', now())
            ->update(['completed' => true]);

        return back();
    }
}