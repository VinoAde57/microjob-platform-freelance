<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'category'    => ['required', 'string', 'max:100'],
            'budget'      => ['required', 'numeric', 'min:0'],
            'deadline'    => ['required', 'date', 'after_or_equal:today'],
            'status'      => ['required', 'in:draft,open,closed'],
        ];
    }
    // Di dalam app/Models/JobListing.php
public function contracts(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Contract::class);
}

}