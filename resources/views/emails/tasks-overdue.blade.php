<x-mail::message>
# مرحباً {{ $user->name }}،

عندك **{{ $tasks->count() }}** مهمة **متأخرة** عن موعدها:

@foreach ($tasks as $task)
- ⚠️ **{{ $task->title }}** — كان المفروض تنتهي في {{ $task->due_date->format('Y-m-d') }}
@endforeach

<x-mail::button :url="route('tasks.index')">
عرض المهام
</x-mail::button>

شكراً،<br>
{{ config('app.name') }}
</x-mail::message>