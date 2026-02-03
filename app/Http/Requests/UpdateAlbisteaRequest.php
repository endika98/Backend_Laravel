<?php

namespace App\Http\Requests;
class UpdateAlbisteaRequest extends ApiFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
                'izena'=> 'required|string|max:255',
                'albistea'=> 'required|max:2000',
                'prezioa'=> 'required|numeric',
                'data'=> 'required|date'
        ];
    }
    public function messages(){
        return [
                "izena.required" => 'el nombre es obligatorio.',
                "izena.string" => 'el nombre debe ser un texto.',
                "izena.max" => 'el nombre no puede tener mas de 255 caracteres.',

                "albistea.required" => 'la descripcion es obligatoria.',
                "albistea.max" => 'la descripcion no puede tener mas de 2000 caracteres.',

                "data.required" => 'la fecha es obligatoria.',
                "data.date" => 'la fecha no es valida.',

                "prezioa.required" => 'el precio es obligatorio.',
                "prezioa.numeric" => 'el precio debe ser numerico.',
        ];
    }

}
