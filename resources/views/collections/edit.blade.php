<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Collection') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-[2.5rem] p-10 border border-gray-100">

                <h1 class="text-3xl font-extrabold text-slate-900 mb-8">Edit: {{ $collection->title }}</h1>

                <form action="{{ route('collections.update', $collection) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div>
                        <label for="title" class="block text-sm font-bold text-slate-700 mb-2">Title</label>
                        <input type="text" name="title" id="title"
                            value="{{ old('title', $collection->title) }}" required
                            class="block w-full border-gray-200 rounded-2xl shadow-sm focus:ring-green-500 focus:border-green-500 p-4 bg-gray-50 text-slate-900">
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="3"
                            class="block w-full border-gray-200 rounded-2xl shadow-sm focus:ring-green-500 focus:border-green-500 p-4 bg-gray-50 text-slate-900">{{ old('description', $collection->description) }}</textarea>
                    </div>

                    {{-- Color Selection--}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-4">Theme Color</label>
                        <div class="flex flex-wrap gap-4">
                            @php
                                $colors = [
                                    '#4ade80' => 'green',
                                    '#3b82f6' => 'blue',
                                    '#f59e0b' => 'orange',
                                    '#ec4899' => 'pink',
                                    '#a855f7' => 'purple',
                                    '#ef4444' => 'red'
                                ];
                            @endphp
                            @foreach ($colors as $hex => $name)
                                <label class="cursor-pointer">
                                    <input type="radio" name="color" value="{{ $hex }}" class="peer hidden"
                                        {{ $collection->color == $hex ? 'checked' : '' }}>
                                    <div class="size-10 rounded-full border-4 border-white shadow-sm ring-1 ring-gray-200 peer-checked:ring-slate-900 peer-checked:scale-110 transition-all"
                                         style="background-color: {{ $hex }};">
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Training Selection --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-4">Select Trainings</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach ($trainings as $training)
                                <label class="flex items-center p-4 bg-gray-50 rounded-2xl border border-gray-100 cursor-pointer hover:bg-white hover:shadow-sm transition group">
                                    <input type="checkbox" name="trainings[]" value="{{ $training->id }}"
                                        class="size-5 rounded border-gray-300 text-green-600 focus:ring-green-500 shadow-sm"
                                        {{ $collection->trainings->contains($training->id) ? 'checked' : '' }}>
                                    {{-- ★ $training->title を $training->name に修正 ★ --}}
                                    <span class="ml-3 font-bold text-slate-700 group-hover:text-slate-900">{{ $training->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-6 pt-10 border-t border-gray-100">
                        <a href="{{ route('collections.index') }}"
                            class="text-sm font-bold text-gray-400 hover:text-slate-600 transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-12 py-4 bg-[#4da061] hover:bg-[#3e8e52] text-white font-extrabold rounded-2xl shadow-lg shadow-green-600/20 transition-all active:scale-95">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>