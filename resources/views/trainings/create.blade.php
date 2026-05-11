<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Exercise') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100 relative">
                
                <a href="{{ route('trainings.index') }}" class="absolute top-8 right-8 text-gray-400 hover:text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>

                <div class="mb-10">
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Add Exercise</h1>
                    <p class="text-gray-500 mt-1">Create a new exercise to add to your workouts.</p>
                </div>

                <form method="POST" action="{{ route('trainings.store') }}" class="space-y-6" enctype="multipart/form-data">
                    @csrf

                    <div class="flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-200 rounded-3xl bg-gray-50 hover:border-green-400 transition cursor-pointer" onclick="document.getElementById('image_path').click()">
                        <div class="text-center" id="preview-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto size-12 text-gray-400 mb-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l1.259 1.259m-16.5 5.25h16.5" />
                            </svg>
                            <p class="text-sm font-bold text-green-600">Upload Exercise Image</p>
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG up to 2MB</p>
                        </div>
                        <img id="image-preview" class="hidden w-40 h-40 object-cover rounded-2xl shadow-md" alt="Preview" />
                        
                        <input type="file" name="image_path" id="image_path" class="hidden" accept="image/*" onchange="previewImage(this)">
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-800 mb-2">Exercise Name</label>
                        <input id="name" type="text" name="name" placeholder="e.g., Barbell Squat" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition" required />
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-bold text-gray-800 mb-2">Exercise Type</label>
                        <select id="type" name="type" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition text-gray-600" required>
                            <option value="compound">Compound</option>
                            <option value="isolation">Isolation</option>
                        </select>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-bold text-gray-800 mb-2">Description</label>
                        <textarea id="description" name="description" placeholder="Describe the exercise..." rows="4" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition resize-none"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-x-6 gap-y-6 pt-4">
                        <div>
                            <label for="weight" class="block text-sm font-bold text-gray-800 mb-2">Weight (lbs)</label>
                            <input id="weight" type="number" name="weight" placeholder="135" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition" required />
                        </div>
                        <div>
                            <label for="pr" class="block text-sm font-bold text-gray-800 mb-2">PR (lbs)</label>
                            <input id="pr" type="number" name="pr" placeholder="225" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition" />
                        </div>
                        <div>
                            <label for="sets" class="block text-sm font-bold text-gray-800 mb-2">Sets</label>
                            <input id="sets" type="number" name="sets" placeholder="4" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition" required />
                        </div>
                        <div>
                            <label for="reps" class="block text-sm font-bold text-gray-800 mb-2">Reps</label>
                            <input id="reps" type="number" name="reps" placeholder="8" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition" required />
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-8 mt-10 border-t border-gray-100">
                        <a href="{{ route('trainings.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl shadow-lg shadow-green-500/20 transition transform hover:-translate-y-0.5">
                            Add Exercise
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

            reader.addEventListener("load", function () {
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