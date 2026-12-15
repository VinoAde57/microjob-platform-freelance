<?php

namespace App\Http\Requests;

use App\Support\Phone;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    private string $loginField = 'login';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->loginField = $this->has('login') ? 'login' : 'email';

        $login = trim((string) $this->input($this->loginField));

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $login = strtolower($login);
        } else {
            $login = Phone::normalize($login);
        }

        $this->merge([
            $this->loginField => $login,
        ]);
    }

    public function rules(): array
    {
        return [
            $this->loginField => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            $this->loginField . '.required' => 'Email atau nomor HP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }

    public function loginField(): string
    {
        return $this->loginField;
    }
}