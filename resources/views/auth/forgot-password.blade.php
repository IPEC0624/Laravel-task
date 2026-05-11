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
            <p class="text-gray-500 mt-1 font-medium">Reset your password</p>
        </div>

        <div class="w-full max-w-md bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
            <div class="mb-6 text-sm text-gray-500 leading-relaxed">
                {{ __('Forgot your password? No problem. Enter your email and we\'ll send you a reset link.') }}
            </div>

            <x-auth-session-status class="mb-4 font-bold text-green-600" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-800 mb-2">Email Address</label>
                    <input id="email" type="email" name="email" :value="old('email')" placeholder="you@example.com" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 transition" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="flex flex-col gap-4">
                    <button type="submit" class="w-full py-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl shadow-lg shadow-green-500/30 transition transform hover:-translate-y-0.5">
                        {{ __('Email Password Reset Link') }}
                    </button>

                    <a href="{{ route('login') }}" class="text-center text-sm font-bold text-gray-400 hover:text-gray-600 transition">
                        Back to Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>