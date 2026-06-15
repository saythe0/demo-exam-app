<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'application_id' => [
                'required',
                'integer',
                'exists:applications,id',
                Rule::unique('reviews', 'application_id'),
            ],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'application_id.required' => 'Выберите заявку.',
            'application_id.exists' => 'Выбранная заявка не найдена.',
            'application_id.unique' => 'Для этой заявки уже есть отзыв.',
            'rating.required' => 'Укажите оценку.',
            'rating.min' => 'Минимальная оценка — 1.',
            'rating.max' => 'Максимальная оценка — 5.',
            'text.required' => 'Введите текст отзыва.',
            'text.min' => 'Отзыв должен быть не короче 10 символов.',
            'text.max' => 'Отзыв должен быть не длиннее 2000 символов.',
        ];
    }
}
