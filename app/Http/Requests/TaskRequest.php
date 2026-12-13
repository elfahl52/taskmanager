<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ✅ مهم جداً!
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status'      => ['required', 'in:' . implode(',', array_keys(Task::STATUSES))],
            'priority'    => ['required', 'in:' . implode(',', array_keys(Task::PRIORITIES))],
            'due_date'    => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان المهمة مطلوب.',
            'status.in'      => 'الحالة المختارة غير صالحة.',
            'priority.in'    => 'الأولوية المختارة غير صالحة.',
            'due_date.date'  => 'تاريخ الاستحقاق غير صحيح.',
        ];
    }
}