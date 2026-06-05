<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookingStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(config('bookings.statuses'))],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Please choose a booking status.',
            'status.in' => 'Please choose a valid booking status.',
        ];
    }
}
