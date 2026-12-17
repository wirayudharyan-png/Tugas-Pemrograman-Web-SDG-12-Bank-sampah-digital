<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RedeemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reward_item_id' => ['required', Rule::exists('reward_items', 'id')->where('is_active', true)],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    public function attributes(): array
    {
        return ['reward_item_id' => 'barang', 'quantity' => 'jumlah'];
    }
}
