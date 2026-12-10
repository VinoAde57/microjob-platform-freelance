<?php

namespace App\Http\Requests;

use App\Models\WorkerSkill;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreWorkerSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $skill = $this->route('skill');

        if (! $user) {
            return false;
        }

        if (! $skill instanceof WorkerSkill) {
            return true;
        }

        return $user && (int) $skill->user_id === (int) $user->id;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/^[\pL\pN][\pL\pN\s.+#&\/-]*$/u',
            ],
            'portfolio_url' => ['nullable', 'string', 'max:2048', 'url:http,https'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama keahlian wajib diisi.',
            'name.min' => 'Nama keahlian harus terdiri dari minimal 2 karakter.',
            'name.max' => 'Nama keahlian maksimal 50 karakter.',
            'name.regex' => 'Gunakan huruf, angka, spasi, atau tanda . + # & / - untuk nama keahlian.',
            'portfolio_url.string' => 'Tautan portofolio harus berupa teks URL yang valid.',
            'portfolio_url.max' => 'Tautan portofolio maksimal 2048 karakter.',
            'portfolio_url.url' => 'Masukkan URL lengkap yang valid, diawali dengan http:// atau https://.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $user = $this->user();
            $name = trim((string) $this->input('name'));
            $skill = $this->route('skill');

            $duplicate = $user?->workerSkills()
                ->where('skill_key', mb_strtolower($name));

            if ($skill instanceof WorkerSkill) {
                $duplicate?->where('id', '!=', $skill->id);
            }

            if ($duplicate && $name !== '' && $duplicate->exists()) {
                $validator->errors()->add('name', 'Keahlian tersebut sudah ada di daftar Anda.');
            }
        }];
    }
}
