<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Models\Training;
use App\Models\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

Route::get('/', function () {
    return view('welcome');
});

// ダッシュボード
Route::get('/dashboard', function () {
    $userId = Auth::id();

    $exercisesCount = Training::where('user_id', $userId)->count();
    $collections = Collection::where('user_id', $userId)->withCount('trainings')->get();
    $collectionsCount = $collections->count();
    $workoutsCount = Training::where('user_id', $userId)->selectRaw('DATE(created_at)')->distinct()->count();

    $streakCount = 0;
    $dates = Training::where('user_id', $userId)->selectRaw('DATE(created_at) as date')->orderBy('date', 'desc')->distinct()->pluck('date');

    if ($dates->isNotEmpty()) {
        $lastDate = Carbon::parse($dates[0]);
        if ($lastDate->isToday() || $lastDate->isYesterday()) {
            foreach ($dates as $index => $date) {
                $expectedDate = Carbon::parse($dates[0])->subDays($index);
                if (Carbon::parse($date)->eq($expectedDate)) {
                    $streakCount++;
                } else {
                    break;
                }
            }
        }
    }

    $recentTrainings = Training::where('user_id', $userId)->latest()->take(3)->get();

    return view('dashboard', compact(
        'exercisesCount',
        'collectionsCount',
        'collections',
        'workoutsCount',
        'streakCount',
        'recentTrainings'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

// 認証が必要なルート
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('trainings', TrainingController::class);
    Route::resource('collections', CollectionController::class);

    // Todo関連
    Route::get('/todo', [TodoController::class, 'index'])->name('todo.index');
    Route::post('/todo', [TodoController::class, 'store'])->name('todo.store');
    Route::delete('/todo/{todoItem}', [TodoController::class, 'destroy'])->name('todo.destroy');
    Route::post('/todo/store-collection', [TodoController::class, 'storeCollection'])->name('todo.storeCollection');
    Route::patch('/todo/{todoItem}/toggle', [TodoController::class, 'toggle'])->name('todo.toggle');
    Route::post('/todo/complete-all', [TodoController::class, 'completeAll'])->name('todo.completeAll');
});


Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

require __DIR__ . '/auth.php';