<x-app-layout>
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-indigo-600">مساحة العمل</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-slate-100">مهامي</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('tasks.export') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                تصدير CSV
            </a>
            <a href="{{ route('tasks.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                + مهمة جديدة
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('tasks.index') }}" class="mb-5 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="grid gap-3 md:grid-cols-[minmax(220px,1fr)_180px_180px_auto]">
            <label class="relative block">
                <span class="sr-only">بحث</span>
                <input name="q" value="{{ request('q') }}" placeholder="ابحث عن مهمة..." class="h-11 w-full rounded-xl border-slate-200 bg-slate-50 ps-10 text-sm text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:bg-slate-800">
                <svg class="absolute right-3 top-3 h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
            </label>
            <select name="status" class="h-11 rounded-xl border-slate-200 bg-slate-50 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">كل الحالات</option>
                @foreach (\App\Models\Task::STATUSES as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <select name="priority" class="h-11 rounded-xl border-slate-200 bg-slate-50 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">كل الأولويات</option>
                @foreach (\App\Models\Task::PRIORITIES as $k => $v)
                    <option value="{{ $k }}" @selected(request('priority') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <button class="h-11 rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white transition hover:bg-slate-800">تطبيق</button>
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @forelse ($tasks as $task)
            <div class="group flex flex-col gap-4 border-b border-slate-100 p-4 transition last:border-b-0 hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/60 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-start gap-3">
                    <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="mt-0.5">
                        @csrf @method('PATCH')
                        <button type="submit" class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 transition {{ $task->status === 'done' ? 'border-emerald-500 bg-emerald-500 text-white' : 'border-slate-300 bg-white hover:border-indigo-500' }}" aria-label="{{ $task->status === 'done' ? 'إعادة المهمة إلى غير مكتملة' : 'إتمام المهمة' }}">
                            @if ($task->status === 'done')
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m4 10 4 4 8-8"/></svg>
                            @endif
                        </button>
                    </form>
                    <div class="min-w-0">
                        <p class="font-semibold {{ $task->status === 'done' ? 'text-slate-400 line-through' : 'text-slate-900 dark:text-slate-100' }}">{{ $task->title }}</p>
                        <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs">
                            <span class="rounded-full px-2 py-1 font-medium {{ $task->priority_color }}">{{ \App\Models\Task::PRIORITIES[$task->priority] }}</span>
                            @if ($task->due_date)
                                <span class="{{ $task->is_overdue ? 'font-semibold text-red-600' : 'text-slate-500' }}">{{ $task->is_overdue ? 'متأخرة · ' : '' }}{{ $task->due_date->format('Y-m-d') }}</span>
                            @else
                                <span class="text-slate-400">بدون موعد استحقاق</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex shrink-0 gap-2 ps-9 sm:ps-0">
                    <a href="{{ route('tasks.edit', $task) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">تعديل</a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('هل تريد حذف هذه المهمة؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-red-600 transition hover:border-red-200 hover:bg-red-50">حذف</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-50 text-2xl">✓</div>
                <h2 class="mt-4 font-bold text-slate-900">لا توجد مهام مطابقة</h2>
                <p class="mt-1 text-sm text-slate-500">جرّب تغيير عوامل التصفية أو أضف مهمة جديدة.</p>
                <a href="{{ route('tasks.create') }}" class="mt-5 inline-flex rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white">أضف مهمة</a>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $tasks->links() }}</div>
</div>
</x-app-layout>