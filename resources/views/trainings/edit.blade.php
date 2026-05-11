<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Exercise') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100 relative">

                <a href="{{ route('trainings.index') }}" class="absolute top-8 right-8 text-gray-400 hover:text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>

                <div class="mb-10">
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Edit Exercise</h1>
                    <p class="text-gray-500 mt-1">Update your exercise details and progress.</p>
                </div>

                <form method="POST" action="{{ route('trainings.update', $training) }}" class="space-y-6"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-200 rounded-3xl bg-gray-50 hover:border-green-400 transition cursor-pointer"
                        onclick="document.getElementById('image_path').click()">

                        <div class="text-center {{ $training->image_path ? 'hidden' : '' }}" id="preview-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="mx-auto size-12 text-gray-400 mb-2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l1.259 1.259m-16.5 5.25h16.5" />
                            </svg>
                            <p class="text-sm font-bold text-green-600">Change Exercise Image</p>
                            <p class="text-xs text-gray-500 mt-1">Click to upload a new image</p>
                        </div>

                        <img id="image-preview"
                            src="{{ $training->image_path ? asset('storage/' . $training->image_path) : '#' }}"
                            class="{{ $training->image_path ? '' : 'hidden' }} w-40 h-40 object-cover rounded-2xl shadow-md"
                            alt="Preview" />

                        <input type="file" name="image_path" id="image_path" class="hidden" accept="image/*"
                            onchange="previewImage(this)">
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-800 mb-2">Exercise Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $training->name) }}"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                            required />
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-bold text-gray-800 mb-2">Exercise Type</label>
                        <select id="type" name="type"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition text-gray-600"
                            required>
                            <option value="compound" {{ old('type', $training->type) == 'compound' ? 'selected' : '' }}>
                                Compound</option>
                            <option value="isolation"
                                {{ old('type', $training->type) == 'isolation' ? 'selected' : '' }}>Isolation</option>
                        </select>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-bold text-gray-800 mb-2">Description</label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition resize-none">{{ old('description', $training->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-x-6 gap-y-6 pt-4">
                        <div>
                            <label for="weight" class="block text-sm font-bold text-gray-800 mb-2">Weight
                                (lbs)</label>
                            <input id="weight" type="number" name="weight"
                                value="{{ old('weight', $training->weight) }}"
                                class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition"
                                required />
                        </div>
                        <div>
                            <label for="pr" class="block text-sm font-bold text-gray-800 mb-2">PR (lbs)</label>
                            <input id="pr" type="number" name="pr" value="{{ old('pr', $training->pr) }}"
                                class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition" />
                        </div>
                        <div>
                            <label for="sets" class="block text-sm font-bold text-gray-800 mb-2">Sets</label>
                            <input id="sets" type="number" name="sets"
                                value="{{ old('sets', $training->sets) }}"
                                class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition"
                                required />
                        </div>
                        <div>
                            <label for="reps" class="block text-sm font-bold text-gray-800 mb-2">Reps</label>
                            <input id="reps" type="number" name="reps"
                                value="{{ old('reps', $training->reps) }}"
                                class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition"
                                required />
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-8 mt-10 border-t border-gray-100">
                        <a href="{{ route('trainings.index') }}"
                            class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-8 py-3 bg-[#4da061] hover:bg-[#3e8e52] text-white font-extrabold rounded-xl shadow-lg shadow-green-500/20 transition transform hover:-translate-y-0.5">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const file = input.files[0];
            const reader = new FileReader();
            const preview = document.getElementById('image-preview');
            const placeholder = document.getElementById('preview-placeholder');

            reader.addEventListener("load", function() {
                preview.src = reader.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }, false);

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
</x-app-layout>
