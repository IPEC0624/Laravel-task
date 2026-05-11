<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 px-4 py-8">
        
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center bg-green-600 p-3 rounded-2xl shadow-lg shadow-green-500/20 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-8 text-white">
                    <rect x="11" y="4" width="2" height="16" rx="1" transform="rotate(45 12 12)" />
                    <ellipse cx="7" cy="7" rx="3" ry="1.5" transform="rotate(45 7 7)" />
                    <ellipse cx="5.5" cy="5.5" rx="2" ry="1" transform="rotate(45 5.5 5.5)" />
                    <ellipse cx="17" cy="17" rx="3" ry="1.5" transform="rotate(45 17 17)" />
                    <ellipse cx="18.5" cy="18.5" rx="2" ry="1" transform="rotate(45 18.5 18.5)" />
                </svg>
            </div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Workout Todo</h1>
            <p class="text-gray-500 mt-1 font-medium">Plan and track your fitness journey</p>
        </div>

        <div class="w-full max-w-md bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
                <p class="text-gray-500 text-sm mt-1">Sign in to your account to continue</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-800 mb-2">Email</label>
                    <input id="email" type="email" name="email" placeholder="you@example.com" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition" required autofocus />
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-sm font-bold text-gray-800">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-bold text-green-600 hover:text-green-700 transition">
                                Forgot password?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" placeholder="Enter your password" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition" required />
                </div>

                <button type="submit" class="w-full py-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl shadow-lg shadow-green-500/30 transition transform hover:-translate-y-0.5">
                    Sign In
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-500">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="text-green-600 font-bold hover:underline ml-1">
                        Create an account
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>