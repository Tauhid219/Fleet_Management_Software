<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /** Failed logins are counted per email and address. */
    public function throttleKey(): string
    {
        return 'login:'.mb_strtolower($this->string('email')).'|'.$this->ip();
    }
}
