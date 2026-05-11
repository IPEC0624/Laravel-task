<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\Collection;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller {

    public function index() {
        $userId = Auth::id();

        $exercisesCount = Training::where('user_id', $userId)->count();

        $collections = Collection::where('user_id', $userId)
            ->withCount('trainings')
            ->get();
        $collectionsCount = $collections->count();

        $workoutsCount = Training::where('user_id', $userId)
            ->selectRaw('DATE(created_at)')
            ->distinct()
            ->count();

        $streakCount = $this->calculateStreak($userId);

        $recentTrainings = Training::where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'exercisesCount',
            'collectionsCount',
            'collections',
            'workoutsCount',
            'streakCount',
            'recentTrainings'
        ));
    }

    private function calculateStreak($userId) {
        $dates = Training::where('user_id', $userId)
            ->selectRaw('DATE(created_at) as date')
            ->orderBy('date', 'desc')
            ->distinct()
            ->pluck('date');

        if ($dates->isEmpty()) return 0;

        $streak = 0;
        $currentDate = Carbon::today();

        $lastTrainingDate = Carbon::parse($dates[0]);
        if (!$lastTrainingDate->isToday() && !$lastTrainingDate->isYesterday()) {
            return 0;
        }

        foreach ($dates as $date) {
            $checkDate = Carbon::parse($date);

            if ($checkDate->eq($lastTrainingDate->copy()->subDays($streak))) {
                $streak++;
            } else {
                break;
            }
        }

        return $streak;
    }
}