<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TodoRequest extends FormRequest
{
    /**
     * All authenticated users may manage their own todos.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Validation rules shared by create and update.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'completed'   => ['sometimes', 'boolean'],
        ];
    }
}

