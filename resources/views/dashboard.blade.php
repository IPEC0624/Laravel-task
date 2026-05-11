<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">

            <div class="text-left">
                <h1 class="text-4xl font-extrabold text-slate-900">Workout Todo</h1>
                <p class="text-lg text-gray-600">Track your workouts and crush your fitness goals</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                {{-- Exercises --}}
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <div class="text-green-600 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12h-15a2.25 2.25 0 0 1-2.25-2.25V9m19.5 0v10.5a2.25 2.25 0 0 1-2.25 2.25h-15" />
                        </svg>
                    </div>
                    <div class="text-4xl font-extrabold text-slate-900">{{ $exercisesCount }}</div>
                    <div class="text-sm font-medium text-gray-500">Exercises</div>
                </div>

                {{-- Collections --}}
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <div class="text-green-600 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-18.6 0-1.258 5.66c-.179.805.42 1.54 1.24 1.54h15.018c.821 0 1.42-.735 1.24-1.54l-1.258-5.66m-18.6 0H21.75m-19.5-22.5L12 9l9-6" />
                        </svg>
                    </div>
                    <div class="text-4xl font-extrabold text-slate-900">{{ $collectionsCount }}</div>
                    <div class="text-sm font-medium text-gray-500">Collections</div>
                </div>

                {{-- Workouts --}}
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <div class="text-green-600 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.75c-.622 0-1.125.504-1.125 1.125v3.375m-6 0v-3.375c0-.621.503-1.125 1.125-1.125h.75c.622 0 1.125.504 1.125 1.125v3.375" />
                        </svg>
                    </div>
                    <div class="text-4xl font-extrabold text-slate-900">{{ $workoutsCount }}</div>
                    <div class="text-sm font-medium text-gray-500">Workouts</div>
                </div>

                {{-- Streak --}}
                <div
                    class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <div class="text-green-600 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
                        </svg>
                    </div>
                    <div class="text-4xl font-extrabold text-slate-900">{{ $streakCount }}</div>
                    <div class="text-sm font-medium text-gray-500">Day Streak</div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-slate-900">Start a Workout</h3>
                    <p class="text-gray-600">Choose a collection to begin your session</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($collections as $collection)
                        <a href="{{ route('collections.index') }}"
                            class="flex items-center justify-between p-6 rounded-xl border-l-4 bg-white hover:bg-gray-50 shadow-sm transition"
                            style="border-color: {{ $collection->color ?? '#10b981' }};">
                            <div>
                                <span class="font-bold text-lg text-slate-900">{{ $collection->title }}</span>
                                <p class="text-sm text-gray-500">{{ $collection->trainings_count }} exercises</p>
                            </div>
                            <div class="text-gray-400">→</div>
                        </a>
                    @empty
                        <div class="col-span-full py-10 text-center border-2 border-dashed border-gray-100 rounded-xl">
                            <p class="text-gray-400">No collections found.</p>
                            <a href="{{ route('collections.create') }}"
                                class="text-green-600 font-bold hover:underline">Create a Collection</a>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-slate-900">Recent Activity</h3>
                    <p class="text-gray-600">Your latest workout sessions</p>
                </div>
                <div class="space-y-4">
                    @forelse($recentTrainings as $training)
                        <div
                            class="flex items-center justify-between p-6 rounded-xl border border-gray-100 bg-white shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="size-12 rounded-lg bg-blue-500 flex items-center justify-center text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="font-bold text-lg text-slate-900">{{ $training->name }}</span>
                                    <p class="text-sm text-gray-500">{{ $training->created_at->format('D, M j') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 text-gray-500">
                                <span class="text-sm font-medium">{{ $training->weight }} lb</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-400 py-4">No recent activity.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
