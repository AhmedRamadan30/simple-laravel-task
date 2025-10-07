<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', 'regex:/^\+[1-9]\d{9,14}$/'],
            'date_of_birth' => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'gender' => ['required', 'in:male,female,other'],
            'country' => ['required', 'string', 'max:255'],
            'comments' => ['nullable', 'string', 'max:2000'],
            'files' => ['required', 'array'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'], // 10MB max
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'contact_email.required' => 'Contact email is required.',
            'contact_email.email' => 'Please provide a valid email address.',
            'contact_phone.required' => 'Contact phone number is required.',
            'contact_phone.regex' => 'Please provide a valid international phone number format (e.g., +1234567890, minimum 11 digits with + prefix).',
            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.before' => 'Date of birth must be before today.',
            'date_of_birth.after' => 'Date of birth must be after 1900.',
            'gender.required' => 'Gender is required.',
            'gender.in' => 'Please select a valid gender option.',
            'country.required' => 'Country is required.',
            'files.required' => 'At least one file is required.',
            'files.*.required' => 'All files are required.',
            'files.*.mimes' => 'Files must be images (jpg, jpeg, png) or PDF documents.',
            'files.*.max' => 'Each file must not exceed 10MB.',
        ];
    }
}

