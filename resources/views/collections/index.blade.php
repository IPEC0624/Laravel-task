<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Collections</h1>
                    <p class="text-gray-500 mt-1">Organize your exercises into workout routines</p>
                </div>
                <a href="{{ route('collections.create') }}" class="inline-flex items-center px-4 py-2 bg-[#4da061] border border-transparent rounded-lg font-bold text-white hover:bg-[#3e8e52] transition shadow-sm">
                    <span class="mr-2">+</span> New Collection
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($collections as $collection)
                    <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow flex flex-col">
                        
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-3">
                                <div class="w-3.5 h-3.5 rounded-full flex-shrink-0" 
                                     style="background-color: {{ $collection->color ?? '#cbd5e1' }};">
                                </div>
                                <h3 class="text-xl font-bold text-gray-800 tracking-tight">
                                    {{ $collection->title }}
                                </h3>
                            </div>
                            
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" @click.away="open = false" class="text-gray-400 hover:text-gray-600 transition-colors focus:outline-none">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                    </svg>
                                </button>

                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     class="absolute right-0 mt-2 w-32 bg-white rounded-lg shadow-xl border border-gray-100 z-10 overflow-hidden"
                                     style="display: none;">
                                    
                                    <a href="{{ route('collections.edit', $collection) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 font-bold transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('collections.destroy', $collection) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this collection?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-bold transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <p class="text-gray-500 text-[14px] leading-relaxed mb-6">
                            {{ $collection->description ?? 'No description provided.' }}
                        </p>

                        <div class="flex items-center gap-2 text-gray-500 mb-4">
                            <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M6.5 6.5h11M6.5 17.5h11M3 9v6m18-6v6M6.5 6.5V17.5M17.5 6.5V17.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="text-[14px] font-medium">{{ $collection->trainings->count() }} exercises</span>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @foreach($collection->trainings->take(5) as $training)
                                <span class="bg-gray-100 text-gray-600 text-[12px] font-semibold px-3 py-1 rounded-md">
                                    {{ $training->name }}
                                </span>
                            @endforeach
                            
                            @if($collection->trainings->count() > 5)
                                <span class="text-gray-400 text-[12px] font-medium py-1 ml-1">
                                    +{{ $collection->trainings->count() - 5 }} more
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center bg-white rounded-xl border-2 border-dashed border-gray-200">
                        <p class="text-gray-400 font-medium">No collections found.</p>
                        <a href="{{ route('collections.create') }}" class="mt-4 inline-block text-[#4da061] font-bold hover:underline">Create your first collection</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>