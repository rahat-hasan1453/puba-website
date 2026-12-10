<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The "Send us a message" form on the Contact page. */
class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Back to the form card, not the top of the page, when something needs fixing. */
    protected function getRedirectUrl(): string
    {
        return route('contact').'#send-message';
    }

    protected function prepareForValidation(): void
    {
        $clean = [];

        // Accept "01712-345678", "01712 345678" or "+880 1712…": keep digits and a leading +
        if (is_string($this->input('phone'))) {
            $clean['phone'] = preg_replace('/[\s\-().]/', '', $this->input('phone'));
        }

        // Browsers send line breaks as \r\n but count them as one character for maxlength
        if (is_string($this->input('message'))) {
            $clean['message'] = str_replace("\r\n", "\n", $this->input('message'));
        }

        $this->merge($clean);
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'topic' => ['required', Rule::in(array_keys(config('contact.topics')))],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            // Bangladeshi mobile: 01[3-9] + 8 digits, optionally with the 88 / +88 country code
            'phone' => ['nullable', 'string', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'university' => ['nullable', 'string', Rule::in(config('contact.universities'))],
            'message' => ['required', 'string', 'max:1000'],
            'consent' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'topic.required' => 'Choose what your message is about.',
            'topic.in' => 'Choose one of the topics above.',
            'name.required' => 'Enter your full name.',
            'name.max' => 'Keep your name to 100 characters or fewer.',
            'email.required' => 'Enter your email address.',
            'email.email' => 'Enter a valid email address, e.g. rahim@example.com.',
            'phone.regex' => 'Enter an 11-digit number, e.g. 01712345678.',
            'university.in' => 'Choose a university from the list.',
            'message.required' => 'Write your message.',
            'message.max' => 'Keep your message to 1,000 characters or fewer.',
            'consent.accepted' => 'Tick the box so we can keep your details and reply.',
        ];
    }
}
