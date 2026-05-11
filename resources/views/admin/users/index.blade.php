<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management (Admin Only)') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-slate-900">Registered Users</h3>
                        <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full uppercase">
                            Total: {{ $users->total() }}
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100">
                                    <th class="py-4 px-2 text-sm font-semibold text-gray-500 uppercase">Name</th>
                                    <th class="py-4 px-2 text-sm font-semibold text-gray-500 uppercase">Email</th>
                                    <th class="py-4 px-2 text-sm font-semibold text-gray-500 uppercase">Role</th>
                                    <th class="py-4 px-2 text-sm font-semibold text-gray-500 uppercase">Joined</th>
                                    <th class="py-4 px-2 text-sm font-semibold text-gray-500 uppercase text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($users as $user)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4 px-2 font-bold text-slate-900">{{ $user->name }}</td>
                                    <td class="py-4 px-2 text-gray-600">{{ $user->email }}</td>
                                    <td class="py-4 px-2">
                                        @if($user->is_admin)
                                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-md font-bold">ADMIN</span>
                                        @else
                                            <span class="bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded-md">USER</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-2 text-gray-500 text-sm">{{ $user->created_at->format('Y/m/d') }}</td>
                                    <td class="py-4 px-2 text-right">
                                        @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('本当にこのユーザーを削除しますか？');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-sm">Delete</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>