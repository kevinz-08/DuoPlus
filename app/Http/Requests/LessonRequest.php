<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LessonRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'card_ids' => ['required', 'array', 'min:1'],
            'card_ids.*' => ['required', 'integer', 'exists:cards,id'],
            'type' => ['required', 'in:daily,reinforcement,custom'],
            'difficulty_level' => ['required', 'integer', 'min:1', 'max:5'],
            'estimated_duration' => ['nullable', 'integer', 'min:1'],
            'instructions' => ['nullable', 'array'],
            'instructions.*' => ['required', 'string', 'max:500'],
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
            'card_ids.required' => 'Debe seleccionar al menos una tarjeta.',
            'card_ids.min' => 'Debe seleccionar al menos una tarjeta.',
            'card_ids.*.exists' => 'Una o más tarjetas seleccionadas no existen.',
            'type.required' => 'El tipo de lección es obligatorio.',
            'type.in' => 'El tipo de lección debe ser diaria, refuerzo o personalizada.',
            'difficulty_level.required' => 'El nivel de dificultad es obligatorio.',
            'difficulty_level.min' => 'El nivel de dificultad debe ser al menos 1.',
            'difficulty_level.max' => 'El nivel de dificultad no puede ser mayor a 5.',
            'estimated_duration.min' => 'La duración estimada debe ser al menos 1 minuto.',
        ];
    }
}
