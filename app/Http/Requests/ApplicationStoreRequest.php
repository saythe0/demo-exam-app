<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethodEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', Rule::enum(PaymentMethodEnum::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'room_id.required' => 'Выберите помещение.',
            'room_id.exists' => 'Выбранное помещение не найдено.',
            'event_date.required' => 'Укажите дату конференции.',
            'event_date.date' => 'Укажите корректную дату конференции.',
            'event_date.after_or_equal' => 'Дата конференции не может быть раньше сегодняшней.',
            'payment_method.required' => 'Выберите способ оплаты.',
        ];
    }
}
