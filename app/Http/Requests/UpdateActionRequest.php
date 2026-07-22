<?php

namespace App\Http\Requests;

use App\Enums\ActionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(ActionType::class)],
            'scheduled_at' => ['required', 'date', 'after_or_equal:today'], // today , future date
            'notes' => ['nullable', 'string'],
        ];
    }
}
