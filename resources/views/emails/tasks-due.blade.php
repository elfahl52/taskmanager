<x-mail::message>
    # أهلاً {{ $user->name }}،

    دي المهام اللي محتاجة انتباهك:

    @foreach ($tasks as $task)
        - **{{ $task->title }}** (ميعاد آخر: {{ $task->due_date->format('Y-m-d') }})
    @endforeach

    <x-mail::button :url="url('/tasks')">
        عرض المهام
    </x-mail::button>

    شكراً،<br>
    {{ config('app.name') }}
</x-mail::message>
