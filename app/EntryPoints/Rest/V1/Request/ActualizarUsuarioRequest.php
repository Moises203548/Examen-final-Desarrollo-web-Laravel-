<?php

namespace App\EntryPoints\Rest\V1\Request;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActualizarUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'string', 'max:50'],
            'clave' => ['sometimes', 'string', 'min:8', 'max:72'],
            'rol' => ['sometimes', 'string', Rule::in(['ADMIN', 'USER'])],
        ];
    }
}
