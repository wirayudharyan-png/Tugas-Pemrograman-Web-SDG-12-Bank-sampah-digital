<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Admin boleh membuat petugas & nasabah; petugas hanya boleh membuat nasabah.
        $allowedRoles = $this->user()->hasRole(Role::Admin)
            ? [Role::Petugas->value, Role::Nasabah->value]
            : [Role::Nasabah->value];

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in($allowedRoles)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:300'],
            'password' => ['required', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama', 'email' => 'email', 'role' => 'peran',
            'phone' => 'nomor HP', 'address' => 'alamat', 'password' => 'kata sandi',
        ];
    }
}
