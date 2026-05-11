<x-app-layout>
    <div class="fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white p-10 rounded-[2.5rem] shadow-xl border border-gray-100 overflow-y-auto max-h-[90vh]">

            <a href="{{ route('collections.index') }}" class="absolute top-8 right-8 text-gray-400 hover:text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>

            <div class="mb-10">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Create Collection</h1>
                <p class="text-gray-500 mt-1 font-medium">Group your exercises into a workout collection.</p>
            </div>

            <form method="POST" action="{{ route('collections.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-bold text-gray-800 mb-2.5">Collection Name</label>
                    <input id="name" type="text" name="title" placeholder="e.g., Leg Day"
                        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-400 transition"
                        required />
                </div>

                <div>
                    <label for="description" class="block text-sm font-bold text-gray-800 mb-2.5">Description</label>
                    <textarea id="description" name="description" placeholder="Describe this workout..." rows="3"
                        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition resize-none"></textarea>
                </div>

                {{-- カラー選択（選択中がはっきりわかる版） --}}
                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2.5">Color</label>
                    <div class="flex flex-wrap items-center gap-4">
                        @php
                            $colorOptions = [
                                ['name' => 'green',  'bg' => 'bg-green-500',  'ring' => 'peer-checked:ring-green-600'],
                                ['name' => 'blue',   'bg' => 'bg-blue-500',   'ring' => 'peer-checked:ring-blue-600'],
                                ['name' => 'orange', 'bg' => 'bg-orange-500', 'ring' => 'peer-checked:ring-orange-600'],
                                ['name' => 'pink',   'bg' => 'bg-pink-500',   'ring' => 'peer-checked:ring-pink-600'],
                                ['name' => 'purple', 'bg' => 'bg-purple-500', 'ring' => 'peer-checked:ring-purple-600'],
                                ['name' => 'red',    'bg' => 'bg-red-500',    'ring' => 'peer-checked:ring-red-600'],
                            ];
                        @endphp

                        @foreach ($colorOptions as $option)
                            <div class="relative size-8">
                                <input type="radio" name="color" value="{{ $option['name'] }}" class="hidden peer"
                                    id="col-{{ $option['name'] }}" {{ $option['name'] === 'green' ? 'checked' : '' }}>

                                <label for="col-{{ $option['name'] }}"
                                    class="absolute inset-0 rounded-full {{ $option['bg'] }} cursor-pointer 
                                           transition-all duration-200
                                           peer-checked:ring-2 peer-checked:ring-offset-2 {{ $option['ring'] }}
                                           hover:scale-110 active:scale-95 shadow-sm">
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2.5">Exercises</label>
                    <div class="border border-gray-100 rounded-2xl p-2 bg-gray-50 max-h-56 overflow-y-auto space-y-1">
                        @forelse($trainings as $training)
                            <label class="flex items-center justify-between p-3 rounded-lg hover:bg-white transition cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="trainings[]" value="{{ $training->id }}"
                                        class="size-5 rounded border-gray-200 text-green-600 focus:ring-green-500">
                                    <span class="font-medium text-gray-900">{{ $training->name }}</span>
                                </div>
                                <span class="text-[10px] font-black text-gray-400 bg-gray-100 px-2 py-0.5 rounded uppercase tracking-tighter">{{ $training->type }}</span>
                            </label>
                        @empty
                            <p class="p-4 text-sm text-gray-400 text-center">No exercises found. Add some first!</p>
                        @endforelse
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-8 mt-10 border-t border-gray-100">
                    <a href="{{ route('collections.index') }}"
                        class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white font-black rounded-xl shadow-lg shadow-green-500/20 transition transform hover:-translate-y-0.5">
                        Create Collection
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>