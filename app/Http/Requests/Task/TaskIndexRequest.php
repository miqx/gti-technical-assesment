<?php

namespace App\Http\Requests\Task;

use App\Enum\TaskPriority;
use App\Enum\TaskStatuses;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class TaskIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // anyone logged in can access this route
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['nullable', new Enum(TaskStatuses::class)],
            'priority' => ['nullable', new Enum(TaskPriority::class)],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'due_date_from' => ['nullable', 'date', 'before_or_equal:due_date_to'],
            'due_date_to' => ['nullable', 'date', 'after_or_equal:due_date_from'],
            'tags' => ['nullable', 'array'],
            'search' => ['nullable', 'string'],
            'sort_by' => ['nullable', 'in:title,priority,due_date,created_at'],
            'sort_order' => ['nullable', 'in:asc,desc'],
        ];
    }
}
