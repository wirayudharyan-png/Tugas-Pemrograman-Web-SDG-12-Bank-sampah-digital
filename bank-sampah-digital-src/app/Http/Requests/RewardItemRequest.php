<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RewardItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'unit' => ['required', 'string', 'max:30'],
            'points_cost' => ['required', 'integer', 'min:1', 'max:10000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama barang',
            'description' => 'deskripsi',
            'unit' => 'satuan',
            'points_cost' => 'harga poin',
            'stock' => 'stok',
        ];
    }
}
