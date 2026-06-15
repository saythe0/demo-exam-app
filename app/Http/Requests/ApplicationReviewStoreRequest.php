<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ApplicationReviewStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Укажите оценку.',
            'rating.integer' => 'Оценка должна быть числом.',
            'rating.min' => 'Минимальная оценка — 1.',
            'rating.max' => 'Максимальная оценка — 5.',
            'text.required' => 'Введите текст отзыва.',
            'text.min' => 'Отзыв должен быть не короче 10 символов.',
            'text.max' => 'Отзыв должен быть не длиннее 2000 символов.',
        ];
    }
}
