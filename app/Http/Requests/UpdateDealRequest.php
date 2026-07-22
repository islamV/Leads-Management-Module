<?php

namespace App\Http\Requests;

use App\Enums\DealStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'product_service' => ['required', 'string', 'max:255'],
            'budget' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::enum(DealStatus::class)],
            'notes' => ['nullable', 'string'],
        ];
    }
}
