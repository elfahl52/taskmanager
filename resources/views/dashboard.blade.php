<x-app-layout>
@php
    $completion = $total ? round(($done / $total) * 100) : 0;
@endphp
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-end justify-between">
        <div>
            <p class="text-sm font-medium text-indigo-600 dark:text-indigo-400">مرحباً، {{ auth()->user()->name }}</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-slate-100">لوحة التحكم</h1>
        </div>
        <a href="{{ route('tasks.create') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ مهمة جديدة</a>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach ([['الكل', $total, 'text-slate-900', 'bg-slate-100'], ['جديدة', $pending, 'text-blue-700', 'bg-blue-50'], ['جارية', $inProgress, 'text-amber-700', 'bg-amber-50'], ['منتهية', $done, 'text-emerald-700', 'bg-emerald-50'], ['متأخرة', $overdue, 'text-red-700', 'bg-red-50']] as [$label, $n, $color, $background])
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg {{ $background }}">
                    <span class="h-2 w-2 rounded-full {{ str_replace('text-', 'bg-', $color) }}"></span>
                </div>
                <div class="text-3xl font-bold {{ $color }}">{{ $n }}</div>
                <div class="mt-1 text-sm text-slate-500">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <section class="mt-6 rounded-2xl border border-orange-200 bg-gradient-to-br from-orange-50 to-amber-50 p-5 shadow-sm dark:border-orange-900/60 dark:from-orange-950/40 dark:to-amber-950/30" aria-label="نظام الاستمرارية">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-500 text-3xl shadow-sm" aria-hidden="true">
                    🔥
                </div>
                <div>
                    <p class="text-sm font-medium text-orange-700 dark:text-orange-300">سلسلة الاستمرارية</p>
                    <p class="mt-1 text-2xl font-black text-slate-900 dark:text-slate-100">
                        {{ $streak['current'] }} {{ $streak['current'] === 1 ? 'يوم' : 'أيام' }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-7 gap-2" aria-label="آخر 7 أيام">
                @foreach ($streak['recent_days'] as $day)
                    <div class="flex flex-col items-center gap-2" title="{{ $day['date'] }}">
                        <span class="text-[11px] font-medium {{ $day['today'] ? 'text-orange-700 dark:text-orange-300' : 'text-slate-500 dark:text-slate-400' }}">
                            {{ \Illuminate\Support\Carbon::parse($day['date'])->translatedFormat('D') }}
                        </span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border
                            {{ $day['completed']
                                ? 'border-orange-500 bg-orange-500 text-white'
                                : ($day['today']
                                    ? 'border-orange-300 border-dashed bg-white dark:bg-slate-900'
                                    : 'border-slate-200 bg-slate-100 text-slate-300 dark:border-slate-700 dark:bg-slate-800') }}">
                            @if ($day['completed'])
                                ✓
                            @else
                                <span class="h-1.5 w-1.5 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="flex gap-6 text-center">
                <div>
                    <div class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ $streak['completed_today'] }}</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">مكتملة اليوم</div>
                </div>
                <div>
                    <div class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ $streak['longest'] }}</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">أطول سلسلة</div>
                </div>
            </div>
        </div>
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-slate-900 dark:text-slate-100">المهام القادمة</h2>
                <a href="{{ route('tasks.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">عرض الكل</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($upcoming as $task)
                    <a href="{{ route('tasks.edit', $task) }}" class="flex items-center justify-between px-5 py-4 transition hover:bg-slate-50 dark:hover:bg-slate-800">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-800 dark:text-slate-200">{{ $task->title }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ \App\Models\Task::PRIORITIES[$task->priority] }}</p>
                        </div>
                        <span class="ms-4 shrink-0 rounded-lg px-2.5 py-1 text-xs {{ $task->is_overdue ? 'bg-red-50 font-semibold text-red-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $task->due_date->format('Y-m-d') }}
                        </span>
                    </a>
                @empty
                    <div class="px-5 py-12 text-center">
                        <p class="font-medium text-slate-700">لا توجد مهام قادمة</p>
                        <p class="mt-1 text-sm text-slate-500">أنت منظم تماماً لهذه المرحلة.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-bold text-slate-900 dark:text-slate-100">نسبة الإنجاز</h2>
            <div class="mt-5 flex items-center justify-center">
                <div class="relative flex h-32 w-32 items-center justify-center rounded-full" style="background: conic-gradient(#4f46e5 {{ $completion * 3.6 }}deg, #e2e8f0 0deg)">
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-white text-center dark:bg-slate-900">
                        <span class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $completion }}%</span>
                    </div>
                </div>
            </div>
            <p class="mt-4 text-center text-sm text-slate-500">{{ $done }} من {{ $total }} مهمة مكتملة</p>
        </section>
    </div>
</div>
</x-app-layout>