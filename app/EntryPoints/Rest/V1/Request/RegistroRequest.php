<?php

namespace App\EntryPoints\Rest\V1\Request;

use Illuminate\Foundation\Http\FormRequest;

class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:50'],
            'clave' => ['required', 'string', 'max:72'],
        ];
    }
}
