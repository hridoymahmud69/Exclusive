<?php

namespace App\Http\Requests\SuperAdmin;

use App\Support\AdminAuthority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')->can('update', $this->route('admin'));
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', Rule::in(AdminAuthority::assignableRoles($this->user('admin')))],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
