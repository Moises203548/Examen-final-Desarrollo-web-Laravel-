<?php

namespace App\EntryPoints\Rest\V1\Request;

use Illuminate\Foundation\Http\FormRequest;

/** Se usa para crear (POST) y para reemplazar (PUT) una canción. */
class GuardarCancionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'ritmo' => ['required', 'string', 'max:50'],
            'duracion' => ['required', 'integer', 'min:1', 'max:7200'],
            'album' => ['required', 'string', 'max:150'],
            'posicionEnAlbum' => ['required', 'integer', 'min:1', 'max:999'],
            'banda' => ['required', 'string', 'max:150'],
            'interprete' => ['required', 'string', 'max:150'],
            'autor' => ['required', 'string', 'max:150'],
            'fechaLanzamiento' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
