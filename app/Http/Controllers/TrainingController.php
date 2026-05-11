<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // ★追加

class TrainingController extends Controller {
    
    public function index() {
        $trainings = Auth::user()->trainings()->latest()->get();
        return view('trainings.index', compact('trainings'));
    }

    public function create() {
        return view('trainings.create');
    }


    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'weight' => 'required|integer',
            'reps' => 'required|integer',
            'sets' => 'required|integer',
            'type' => 'required|in:compound,isolation',
            'description' => 'nullable|string',
            'pr' => 'nullable|integer', // ★追加
            'image_path' => 'nullable|image|max:2048', // ★画像バリデーション
        ]);

        
        if ($request->hasFile('image_path')) {
            // storage/app/public/trainings フォルダに保存
            $path = $request->file('image_path')->store('trainings', 'public');
            $validated['image_path'] = $path;
        }

        auth()->user()->trainings()->create($validated);

        return redirect()->route('trainings.index')->with('success', 'registered');
    }

    public function show(Training $training) {
        return view('trainings.show', compact('training'));
    }

    public function edit(Training $training) {
        if ($training->user_id !== Auth::id()) {
            abort(403);
        }
        return view('trainings.edit', compact('training'));
    }


    public function update(Request $request, Training $training) {
        if ($training->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'weight' => 'required|integer',
            'reps' => 'required|integer',
            'sets' => 'required|integer',
            'type' => 'required|in:compound,isolation',
            'description' => 'nullable|string',
            'pr' => 'nullable|integer',
            'image_path' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            if ($training->image_path) {
                Storage::disk('public')->delete($training->image_path);
            }
            $validated['image_path'] = $request->file('image_path')->store('trainings', 'public');
        }

        $training->update($validated);

        return redirect()->route('trainings.index')->with('success', 'updated');
    }

    public function destroy(Training $training) {
        if ($training->user_id === Auth::id()) {
            
            if ($training->image_path) {
                Storage::disk('public')->delete($training->image_path);
            }
            $training->delete();
        }
        return redirect()->route('trainings.index'); // ★タイポ修正 (trinings -> trainings)
    }
}