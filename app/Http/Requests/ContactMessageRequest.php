<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;

class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Trim input and strip control characters before validation.
     */
    protected function prepareForValidation(): void
    {
        $clean = fn ($value, bool $multiline = false) => is_string($value)
            ? trim(preg_replace($multiline ? '/[^\P{C}\n\t]/u' : '/\p{C}/u', '', $value))
            : $value;

        $this->merge([
            'name' => $clean($this->input('name')),
            'email' => $clean($this->input('email')),
            'subject' => $clean($this->input('subject')),
            'message' => $clean(str_replace("\r\n", "\n", (string) $this->input('message')), true),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email:rfc,strict', 'max:150'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Your name looks too short.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please add a subject.',
            'subject.min' => 'The subject is too short.',
            'message.required' => 'Please write a message.',
            'message.min' => 'Your message should be at least 10 characters.',
            'message.max' => 'Your message can be up to 5000 characters.',
        ];
    }

    /**
     * Basic spam signals: the hidden honeypot field was filled in, or the
     * form was submitted faster than a person could type it.
     */
    public function looksLikeSpam(): bool
    {
        if (filled($this->input('website'))) {
            return true;
        }

        try {
            $renderedAt = (int) Crypt::decryptString((string) $this->input('_started'));
        } catch (DecryptException) {
            return true;
        }

        return now()->timestamp - $renderedAt < (int) config('services.contact.min_seconds', 3);
    }
}
