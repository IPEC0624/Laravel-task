{{-- ナビゲーションと同じ背景色 #0f1117 と境界線 gray-800 --}}
<footer class="bg-[#0f1117] border-t border-gray-800 py-12 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center justify-center text-center space-y-4">

            <div
                class="bg-green-600 p-3 rounded-2xl text-white shadow-lg shadow-green-500/10 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-8">
                    <rect x="11" y="4" width="2" height="16" rx="1" transform="rotate(45 12 12)" />
                    <ellipse cx="7" cy="7" rx="3" ry="1.5" transform="rotate(45 7 7)" />
                    <ellipse cx="5.5" cy="5.5" rx="2" ry="1"
                        transform="rotate(45 5.5 5.5)" />
                    <ellipse cx="17" cy="17" rx="3" ry="1.5" transform="rotate(45 17 17)" />
                    <ellipse cx="18.5" cy="18.5" rx="2" ry="1"
                        transform="rotate(45 18.5 18.5)" />
                </svg>
            </div>

            <div class="text-2xl font-black text-white tracking-tight">
                NoWorkOut<span class="text-green-400">NoLife</span>
            </div>

            <div class="pt-2">
                <p class="text-gray-500 text-xs font-medium tracking-widest uppercase">
                    &copy; {{ date('Y') }} All rights reserved.
                </p>
            </div>

        </div>
    </div>
</footer>
