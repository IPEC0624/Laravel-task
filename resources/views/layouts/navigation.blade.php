<nav x-data="{ open: false }" class="bg-[#0f1117] border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                {{-- ロゴ --}}
                <div class="shrink-0 flex items-center gap-3">
                    <div class="bg-green-600 p-2.5 rounded-xl text-white shadow-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <rect x="11" y="4" width="2" height="16" rx="1"
                                transform="rotate(45 12 12)" />
                            <ellipse cx="7" cy="7" rx="3" ry="1.5"
                                transform="rotate(45 7 7)" />
                            <ellipse cx="5.5" cy="5.5" rx="2" ry="1"
                                transform="rotate(45 5.5 5.5)" />
                            <ellipse cx="17" cy="17" rx="3" ry="1.5"
                                transform="rotate(45 17 17)" />
                            <ellipse cx="18.5" cy="18.5" rx="2" ry="1"
                                transform="rotate(45 18.5 18.5)" />
                        </svg>
                    </div>
                    <a href="{{ route('dashboard') }}" class="text-2xl font-black text-white tracking-tight">
                        NoWorkOut<span class="text-green-400">NoLife</span>
                    </a>
                </div>

                <div class="hidden space-x-8 md:-my-px md:ms-10 md:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-gray-400 hover:text-white border-none">
                        {{ __('Home') }}
                    </x-nav-link>
                    <x-nav-link :href="route('trainings.index')" :active="request()->routeIs('trainings.*')" class="text-gray-400 hover:text-white border-none">
                        {{ __('Trainings') }}
                    </x-nav-link>
                    <x-nav-link :href="route('collections.index')" :active="request()->routeIs('collections.*')" class="text-gray-400 hover:text-white border-none">
                        {{ __('Collections') }}
                    </x-nav-link>
                    <x-nav-link :href="route('todo.index')" :active="request()->routeIs('todo.*')" class="text-gray-400 hover:text-white border-none">
                        {{ __('Todo') }}
                    </x-nav-link>

                    @if (Auth::check() && Auth::user()->is_admin)
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')"
                            class="text-green-400 hover:text-green-300 border-none font-bold">
                            {{ __('User Management') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden md:flex md:items-center md:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-400 bg-transparent hover:text-white focus:outline-none transition">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth
            </div>

            <div class="-me-2 flex items-center md:hidden">
                <button @click="open = ! open"
                    class="p-2 rounded-xl text-gray-400 hover:text-white border border-gray-700">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }" class="hidden md:hidden bg-[#0f1117] border-t border-gray-800">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="text-gray-300">Home</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('trainings.index')" :active="request()->routeIs('trainings.index')"
                class="text-gray-300">Trainings</x-responsive-nav-link>

            @if (Auth::check() && Auth::user()->is_admin)
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="text-green-400 font-bold">
                    User Management
                </x-responsive-nav-link>
            @endif
        </div>

        @auth
            <div class="pt-4 pb-1 border-t border-gray-800">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-200">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">Log Out</x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>
