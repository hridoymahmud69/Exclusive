<?php

namespace App\Http\Requests\Auth;

use App\Enums\Area;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Area::fromRequest($this)->passwordRule()],
        ];
    }
}
