<x-app-layout>
@php
    $editing = $task->exists;
@endphp
<div class="max-w-3xl px-4 py-8 mx-auto sm:px-6">
    <a href="{{ route('tasks.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold transition text-slate-500 hover:text-indigo-600">
        <svg class="w-4 h-4 rotate-180" viewBox="0 0 20 20" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m12 4-6 6 6 6"/></svg>
        رجوع إلى المهام
    </a>

    <div class="mt-5 bg-white border shadow-sm rounded-2xl border-slate-200 dark:border-slate-800 dark:bg-slate-900">
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800">
            <h1 class="text-xl font-bold text-slate-900 dark:text-slate-100">{{ $editing ? 'تعديل المهمة' : 'إنشاء مهمة جديدة' }}</h1>
            <p class="mt-1 text-sm text-slate-500">أدخل تفاصيل المهمة وحدد موعدها وأولويتها.</p>
        </div>
            @if ($errors->any())
            <div class="p-4 mb-4 border border-red-200 bg-red-50 rounded-xl">
                <p class="mb-2 font-semibold text-red-800">⚠️ فيه مشاكل في البيانات:</p>
                <ul class="space-y-1 text-sm text-red-700 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        <form method="POST" action="{{ $editing ? route('tasks.update', $task) : route('tasks.store') }}" class="p-6 space-y-5">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div>
                <label for="title" class="block mb-2 text-sm font-semibold text-slate-700">عنوان المهمة <span class="text-red-500">*</span></label>
                <input id="title" name="title" value="{{ old('title', $task->title) }}" required maxlength="150" class="w-full text-sm h-11 rounded-xl border-slate-200 bg-white text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" placeholder="مثال: مراجعة التقرير الأسبوعي">
                @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block mb-2 text-sm font-semibold text-slate-700">الوصف</label>
                <textarea id="description" name="description" rows="4" maxlength="2000" class="w-full text-sm rounded-xl border-slate-200 bg-white text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100" placeholder="أضف تفاصيل أو ملاحظات للمهمة">{{ old('description', $task->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-3">
                <div>
                    <label for="status" class="block mb-2 text-sm font-semibold text-slate-700">الحالة</label>
                    <select id="status" name="status" required class="w-full text-sm h-11 rounded-xl border-slate-200 bg-white text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        @foreach (\App\Models\Task::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $task->status ?? 'pending') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="priority" class="block mb-2 text-sm font-semibold text-slate-700">الأولوية</label>
                    <select id="priority" name="priority" required class="w-full text-sm h-11 rounded-xl border-slate-200 bg-white text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        @foreach (\App\Models\Task::PRIORITIES as $key => $label)
                            <option value="{{ $key }}" @selected(old('priority', $task->priority ?? 'medium') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="due_date" class="block mb-2 text-sm font-semibold text-slate-700">تاريخ الاستحقاق</label>
                    <input id="due_date" type="date" name="due_date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}" class="w-full text-sm h-11 rounded-xl border-slate-200 bg-white text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    @error('due_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-5 border-t border-slate-100 sm:flex-row sm:justify-end">
                <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center px-5 text-sm font-semibold border h-11 rounded-xl border-slate-200 text-slate-700 hover:bg-slate-50">إلغاء</a>
                <button type="submit" class="inline-flex items-center justify-center px-5 text-sm font-semibold text-white bg-indigo-600 shadow-sm h-11 rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    {{ $editing ? 'حفظ التغييرات' : 'إنشاء المهمة' }}
                </button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
