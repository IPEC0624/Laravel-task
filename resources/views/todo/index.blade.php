<x-app-layout>
    <div class="py-12 bg-[#f4f7f5] min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-10 flex justify-between items-end">
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight">Todo Lists</h1>
                    <p class="text-slate-500 font-bold mt-2">Create and manage your daily workout plans</p>
                </div>
            </div>

            <div class="mb-20"> 
                <form action="{{ route('todo.store') }}" method="POST" class="flex gap-3 mb-6">
                    @csrf
                    <select name="training_id" class="flex-1 rounded-2xl border-slate-200 bg-white font-bold text-slate-600 focus:ring-[#4da061] focus:border-[#4da061] shadow-sm transition-all">
                        <option value="">Choose individual exercise...</option>
                        @foreach(\App\Models\Training::where('user_id', Auth::id())->get() as $training)
                            <option value="{{ $training->id }}">{{ $training->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-[#4da061] text-white px-8 py-3 rounded-2xl font-black shadow-lg shadow-green-500/20 hover:bg-green-700 transition-all uppercase text-sm tracking-widest whitespace-nowrap">
                        Add
                    </button>
                </form>

                <form action="{{ route('todo.storeCollection') }}" method="POST" class="flex gap-3">
                    @csrf
                    <select name="collection_id" class="flex-1 rounded-2xl border-slate-200 bg-white font-bold text-slate-600 focus:ring-[#4da061] focus:border-[#4da061] shadow-sm transition-all">
                        <option value="">Add from your Collections (Bulk)...</option>
                        @foreach(\App\Models\Collection::where('user_id', Auth::id())->with('trainings')->get() as $col)
                            <option value="{{ $col->id }}">{{ $col->title }} ({{ $col->trainings->count() }} items)</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-[#4da061] text-white px-8 py-3 rounded-2xl font-black shadow-lg shadow-green-500/20 hover:bg-green-700 transition-all uppercase text-sm tracking-widest whitespace-nowrap">
                        Bulk Add
                    </button>
                </form>
            </div>

            <h2 class="flex items-center gap-3 text-xl font-black text-slate-800 mb-6 mt-10 px-2">
                <span class="text-2xl">📅</span> Today's Plan
            </h2>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
                
                <div class="flex justify-between items-start mb-10">
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 mb-3">Daily Workout</h3>
                        <div class="flex items-center gap-6 text-slate-400 font-bold">
                            <div class="flex items-center gap-2">
                                <svg class="size-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <span class="text-sm uppercase tracking-wide">{{ now()->format('D, M j') }}</span>
                            </div>
                            <span class="text-slate-100">|</span>
                            <div class="flex items-center gap-2">
                                <svg class="size-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" /></svg>
                                <span class="text-sm uppercase tracking-wide">{{ $todos->count() }} exercises</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-10">
                    @php
                        $done = $todos->where('completed', true)->count();
                        $total = $todos->count();
                        $percent = $total > 0 ? ($done / $total) * 100 : 0;
                    @endphp
                    <div class="flex justify-between items-center text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">
                        <span>Progress</span>
                        <span class="text-slate-900">{{ $done }} / {{ $total }}</span>
                    </div>
                    <div class="w-full bg-slate-50 h-2.5 rounded-full overflow-hidden shadow-inner">
                        <div class="bg-[#4da061] h-full transition-all duration-1000 ease-out shadow-[0_0_15px_rgba(77,160,97,0.4)]" style="width: {{ $percent }}%"></div>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($todos as $todo)
                    <div class="bg-white p-6 rounded-[1.8rem] border border-slate-50 shadow-sm flex items-center justify-between group hover:border-slate-200 hover:shadow-md transition-all duration-300">
                        <div class="flex items-center gap-6">
                            <form action="{{ route('todo.toggle', ['todoItem' => $todo->id]) }}" method="POST" class="flex items-center">
                                @csrf @method('PATCH')
                                <input type="checkbox" onchange="this.form.submit()" {{ $todo->completed ? 'checked' : '' }} 
                                    class="size-8 rounded-xl border-2 border-slate-100 text-[#4da061] focus:ring-[#4da061] cursor-pointer transition-all duration-300">
                            </form>
                            <div>
                                <p class="font-black text-slate-800 text-lg leading-tight transition-all {{ $todo->completed ? 'line-through text-slate-300 opacity-50' : '' }}">
                                    {{ $todo->training->name }}
                                </p>
                                <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.15em] mt-1.5">
                                    {{ $todo->training->sets }} sets x {{ $todo->training->reps }} reps @ {{ $todo->training->weight }}kg
                                </p>
                            </div>
                        </div>
                        {{-- 修正ポイント：この削除フォームが @forelse の中にある必要があります --}}
                        <form action="{{ route('todo.destroy', ['todoItem' => $todo->id]) }}" method="POST" onsubmit="return confirm('Remove from today\'s list?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-200 hover:text-red-500 p-2 transition-colors duration-300">
                                <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                    @empty
                    <div class="text-center py-24 bg-slate-50/50 rounded-[2.5rem] border-2 border-dashed border-slate-100">
                        <div class="size-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm text-2xl">💪</div>
                        <p class="text-slate-300 font-black uppercase tracking-widest text-xs">Your list is empty</p>
                    </div>
                    @endforelse
                </div>

                @if($todos->count() > 0)
                <form action="{{ route('todo.completeAll') }}" method="POST" class="mt-10">
                    @csrf
                    <button type="submit" class="w-full py-5 border border-slate-100 rounded-[1.8rem] font-black text-xs text-slate-400 uppercase tracking-[0.25em] hover:bg-slate-900 hover:text-white hover:border-slate-900 transition-all flex items-center justify-center gap-3 group">
                        <svg class="size-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Mark All Complete
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>