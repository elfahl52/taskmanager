<x-mail::message>
# صباح الخير {{ $user->name }}،

إليك ملخص مهامك لهذا اليوم:

## المهام المستحقة اليوم ({{ $tasksDueToday->count() }})
@forelse ($tasksDueToday as $task)
- **{{ $task->title }}**
@empty
لا توجد مهام غير مكتملة مستحقة اليوم.
@endforelse

## المهام المتأخرة ({{ $overdueTasks->count() }})
@forelse ($overdueTasks as $task)
- **{{ $task->title }}** — كان موعدها {{ $task->due_date->format('Y-m-d') }}
@empty
لا توجد مهام متأخرة.
@endforelse

## إنجازات الأمس ({{ $completedYesterday->count() }})
@forelse ($completedYesterday as $task)
- **{{ $task->title }}**
@empty
لم تسجل مهام مكتملة بالأمس. يوم جديد وفرصة جديدة!
@endforelse

<x-mail::button :url="route('tasks.index')">
عرض مهامي
</x-mail::button>

بالتوفيق،<br>
{{ config('app.name') }}
</x-mail::message>
