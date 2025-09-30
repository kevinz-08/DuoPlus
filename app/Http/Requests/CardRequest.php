<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CardRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        $cardId = $this->route('card') ? $this->route('card')->id : null;
        
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'rfid_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cards')->ignore($cardId)
            ],
            'interaction_method' => ['required', 'in:visual,auditory,tactile'],
            'translations' => ['required', 'array'],
            'translations.*.phrase' => ['required', 'string', 'max:255'],
            'translations.*.audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg', 'max:10240'],
            'category' => ['nullable', 'string', 'max:100'],
            'difficulty_level' => ['required', 'integer', 'min:1', 'max:5'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'title.required' => 'El título es obligatorio.',
            'rfid_code.required' => 'El código RFID es obligatorio.',
            'rfid_code.unique' => 'Este código RFID ya está en uso.',
            'interaction_method.required' => 'El método de interacción es obligatorio.',
            'interaction_method.in' => 'El método de interacción debe ser visual, auditivo o táctil.',
            'translations.required' => 'Las traducciones son obligatorias.',
            'translations.*.phrase.required' => 'La frase en cada idioma es obligatoria.',
            'difficulty_level.required' => 'El nivel de dificultad es obligatorio.',
            'difficulty_level.min' => 'El nivel de dificultad debe ser al menos 1.',
            'difficulty_level.max' => 'El nivel de dificultad no puede ser mayor a 5.',
        ];
    }
}
