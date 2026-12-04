<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        // La pertenencia de la meta se revisa en el controlador.
        return true;
    }

    public function rules(): array
    {
        $creating = $this->isMethod('post') && ! $this->route('goal');

        return [
            'name' => ['required', 'string', 'max:80'],
            'target_amount' => ['required', 'numeric', 'min:1', 'max:9999999999.99'],
            // Al crear no se permite una fecha pasada; al editar sí (la meta pudo vencer)
            'deadline' => array_filter(['required', 'date', $creating ? 'after_or_equal:today' : null]),
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'target_amount' => 'monto objetivo',
            'deadline' => 'fecha límite',
            'image' => 'imagen',
        ];
    }

    public function messages(): array
    {
        return [
            'deadline.after_or_equal' => 'La fecha límite no puede estar en el pasado.',
            'image.max' => 'La imagen no puede pesar más de 5 MB.',
        ];
    }
}
