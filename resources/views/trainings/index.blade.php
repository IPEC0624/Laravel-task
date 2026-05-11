<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Exercises') }}
            </h2>
            <a href="{{ route('trainings.create') }}"
                class="md:hidden inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition">
                + Add
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div id="success-message"
                    class="flex items-center p-4 bg-green-50 border-l-4 border-green-500 rounded-r-2xl shadow-sm transition-opacity duration-500">
                    <div class="flex-shrink-0 bg-green-500 rounded-full p-1">
                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-bold text-green-800">
                            {{ session('success') == 'registered' ? 'Successfully added to library!' : session('success') }}
                        </p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="ml-auto text-green-400">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M6 18L18 6M6 6l12 12" stroke-width="2" />
                        </svg>
                    </button>
                </div>
            @endif

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-200 pb-6">
                <div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Your Library</h1>
                    <p class="text-gray-500 mt-1 font-medium">Manage and track your workout progress</p>
                </div>
                <a href="{{ route('trainings.create') }}"
                    class="inline-flex items-center justify-center px-8 py-4 bg-[#4da061] border border-transparent rounded-2xl font-black text-white shadow-xl shadow-green-500/30 hover:bg-[#3e8e52] hover:-translate-y-1 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Exercise
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                @forelse($trainings as $training)
                    <div
                        class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 hover:shadow-2xl transition-all duration-300 overflow-hidden group">

                        <div class="relative p-8 flex justify-between items-start">
                            <div class="z-10 w-2/3">
                                <span
                                    class="inline-block px-3 py-1 {{ ($training->type ?? 'compound') === 'compound' ? 'bg-green-100 text-green-700' : 'bg-indigo-100 text-indigo-700' }} text-[10px] font-black rounded-lg mb-3 uppercase tracking-widest">
                                    {{ $training->type ?? 'Exercise' }}
                                </span>
                                <h3
                                    class="text-2xl font-black text-gray-900 leading-tight group-hover:text-[#4da061] transition-colors">
                                    {{ $training->title ?? $training->name }}</h3>
                                <p class="text-gray-500 text-sm mt-3 line-clamp-2">{{ $training->description }}</p>
                            </div>

                            <div class="relative z-50" x-data="{ open: false }">
                                <button @click="open = !open" @click.away="open = false"
                                    class="text-gray-300 hover:text-gray-600 transition-colors focus:outline-none p-2">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                    </svg>
                                </button>

                                <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="transform opacity-0 scale-95"
                                    x-transition:enter-end="transform opacity-100 scale-100"
                                    class="absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-xl border border-gray-100 z-50 overflow-hidden"
                                    style="display: none;">

                                    <a href="{{ route('trainings.edit', $training) }}"
                                        class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 font-bold transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('trainings.destroy', $training) }}" method="POST"
                                        onsubmit="return confirm('Delete this exercise?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 font-bold border-t border-gray-50 transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="absolute top-0 right-0 w-1/2 h-full -z-0">
                                @if ($training->image_path)
                                    <img src="{{ asset('storage/' . $training->image_path) }}"
                                        class="w-full h-full object-cover opacity-10 group-hover:opacity-20 transition-opacity">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-l from-transparent to-white"></div>
                            </div>
                        </div>

                        <div class="px-8 pb-8 relative z-10">
                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-gray-50 p-4 rounded-3xl text-center">
                                    <p class="text-gray-400 text-[10px] font-bold uppercase mb-1">Weight</p>
                                    <p class="text-gray-900 font-black text-lg">{{ $training->weight ?? '0' }}<span
                                            class="text-xs ml-1 uppercase">lb</span></p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-3xl text-center border-x border-gray-100">
                                    <p class="text-gray-400 text-[10px] font-bold uppercase mb-1">Sets x Reps</p>
                                    <p class="text-gray-900 font-black text-lg">{{ $training->sets ?? '0' }}<span
                                            class="text-gray-400 mx-1 text-xs">×</span>{{ $training->reps ?? '0' }}</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-3xl text-center">
                                    <p class="text-green-600/60 text-[10px] font-bold uppercase mb-1">Best</p>
                                    <p class="text-[#4da061] font-black text-lg">{{ $training->pr ?? '---' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="lg:col-span-2 py-20 text-center bg-white rounded-[3rem] border-2 border-dashed border-gray-200">
                        <p class="text-gray-400 font-medium">No exercises added yet. Start your journey!</p>
                        <a href="{{ route('trainings.create') }}"
                            class="mt-4 inline-block text-[#4da061] font-bold hover:underline">Add your first
                            exercise</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            const msg = document.getElementById('success-message');
            if (msg) {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            }
        }, 4000);
    </script>
</x-app-layout>
