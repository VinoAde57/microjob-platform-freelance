<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Models\WorkerSkill;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreWorkerSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        $skill = $this->route('skill');

        if (! $skill instanceof WorkerSkill) {
            return true;
        }

        $user = $this->user() ?? User::first();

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
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama keahlian wajib diisi.',
            'name.min' => 'Nama keahlian harus terdiri dari minimal 2 karakter.',
            'name.max' => 'Nama keahlian maksimal 50 karakter.',
            'name.regex' => 'Gunakan huruf, angka, spasi, atau tanda . + # & / - untuk nama keahlian.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $user = $this->user() ?? User::first();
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
