<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WasteCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $ignore = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('waste_categories', 'name')->ignore($ignore)],
            'description' => ['nullable', 'string', 'max:500'],
            'points_per_kg' => ['required', 'integer', 'min:0', 'max:100000'],
            'price_per_kg' => ['required', 'integer', 'min:0', 'max:10000000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama kategori',
            'description' => 'deskripsi',
            'points_per_kg' => 'poin per kg',
            'price_per_kg' => 'harga per kg',
        ];
    }
}
