<?php

namespace App\Http\Requests\Task;

use App\Enum\TaskPriority;
use App\Enum\TaskStatuses;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Any user can create a task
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
            'title' => ['required', 'string', 'max:255', 'min:5'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', Rule::in(TaskStatuses::values())],
            'priority' => ['nullable', Rule::in(TaskPriority::values())],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'metadata' => ['nullable', 'array'],
        ];
    }
}
