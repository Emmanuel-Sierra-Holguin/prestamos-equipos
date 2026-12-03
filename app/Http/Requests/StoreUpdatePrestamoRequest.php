<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUpdatePrestamoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $prestamo = $this->route('prestamo');
        $id = is_object($prestamo) ? $prestamo->id : $prestamo;

        return [
            'codigo_equipo' => [
                'required',
                'string',
                'max:40',
                Rule::unique('prestamos', 'codigo_equipo')->ignore($id),
            ],
            'equipo_o_sala' => ['required', 'string', 'max:120'],
            'solicitante' => ['required', 'string', 'max:120'],
            'ficha_o_area' => ['nullable', 'string', 'max:40'],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo_equipo.required' => 'El código del equipo o puesto es obligatorio.',
            'codigo_equipo.string' => 'El código debe ser un texto válido.',
            'codigo_equipo.max' => 'El código no puede superar 40 caracteres.',
            'codigo_equipo.unique' => 'Ese código de equipo o puesto ya está registrado.',
            'equipo_o_sala.required' => 'El equipo o sala de cómputo es obligatorio.',
            'equipo_o_sala.string' => 'El equipo o sala debe ser un texto válido.',
            'equipo_o_sala.max' => 'El equipo o sala no puede superar 120 caracteres.',
            'solicitante.required' => 'El nombre del solicitante es obligatorio.',
            'solicitante.string' => 'El solicitante debe ser un texto válido.',
            'solicitante.max' => 'El solicitante no puede superar 120 caracteres.',
            'ficha_o_area.string' => 'La ficha o área debe ser un texto válido.',
            'ficha_o_area.max' => 'La ficha o área no puede superar 40 caracteres.',
        ];
    }
}