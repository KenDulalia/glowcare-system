<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'service' => ['required', 'string', Rule::in(array_keys(config('bookings.services')))],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'service.required' => 'Please choose a service.',
            'service.in' => 'Please choose one of the available services.',
            'appointment_date.required' => 'Please choose a preferred date.',
            'appointment_date.after_or_equal' => 'Please choose today or a future date.',
            'appointment_time.required' => 'Please choose a preferred time.',
            'notes.max' => 'Notes must not be longer than 500 characters.',
        ];
    }
}
