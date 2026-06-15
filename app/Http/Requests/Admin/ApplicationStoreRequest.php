<?php

namespace App\Http\Requests\Admin;

use App\Enums\ApplicationStatusEnum;
use App\Enums\PaymentMethodEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'event_date' => ['required', 'date'],
            'payment_method' => ['required', Rule::enum(PaymentMethodEnum::class)],
            'status' => ['required', Rule::enum(ApplicationStatusEnum::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Выберите пользователя.',
            'user_id.exists' => 'Выбранный пользователь не найден.',
            'room_id.required' => 'Выберите помещение.',
            'room_id.exists' => 'Выбранное помещение не найдено.',
            'event_date.required' => 'Укажите дату конференции.',
            'event_date.date' => 'Укажите корректную дату конференции.',
            'payment_method.required' => 'Выберите способ оплаты.',
            'status.required' => 'Выберите статус заявки.',
        ];
    }
}
