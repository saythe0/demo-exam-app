<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class ReviewUpdateRequest extends ReviewStoreRequest
{
    public function rules(): array
    {
        return [
            'application_id' => [
                'required',
                'integer',
                'exists:applications,id',
                Rule::unique('reviews', 'application_id')->ignore($this->route('review')),
            ],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }
}
