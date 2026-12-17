<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dibatasi middleware EnsureRole di routes/web.php
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', Role::Nasabah->value)],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.waste_category_id' => [
                'required', 'distinct',
                Rule::exists('waste_categories', 'id')->where('is_active', true),
            ],
            'items.*.weight_kg' => ['required', 'numeric', 'between:0.01,1000', 'decimal:0,2'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'nasabah',
            'items' => 'daftar sampah',
            'items.*.waste_category_id' => 'kategori sampah',
            'items.*.weight_kg' => 'berat',
            'note' => 'catatan',
        ];
    }
}
