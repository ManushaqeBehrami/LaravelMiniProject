<?php

namespace App\Http\Requests\IssueTracker;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $deadlineRules = ['nullable', 'date'];

        if ($this->filled('start_date')) {
            $deadlineRules[] = 'after_or_equal:start_date';
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'deadline' => $deadlineRules,
        ];
    }
}
