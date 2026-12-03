<?php

namespace App\EntryPoints\Rest\V1\Request;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CrearUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:50'],
            'clave' => ['required', 'string', 'min:8', 'max:72'],
            'rol' => ['required', 'string', Rule::in(['ADMIN', 'USER'])],
        ];
    }
}
