<?php

namespace App\Http\Requests\Admin;

use App\Enums\ApplicationStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationStatusUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ApplicationStatusEnum::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Выберите статус заявки.',
        ];
    }
}
