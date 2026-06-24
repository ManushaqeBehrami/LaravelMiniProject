<?php

namespace App\Http\Requests\IssueTracker;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('issue_tracker_tags', 'name')],
            'color' => ['nullable', 'string', 'max:32'],
        ];
    }
}
