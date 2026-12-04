<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // La ruta ya está protegida por el middleware "auth".
        // La pertenencia de la transacción se revisa en el controlador.
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(TransactionType::class)],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            // La categoría debe existir Y ser del mismo tipo (no un gasto con categoría de ingreso).
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('type', $this->input('type')),
            ],
            'occurred_at' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'tipo',
            'amount' => 'monto',
            'category_id' => 'categoría',
            'occurred_at' => 'fecha y hora',
            'description' => 'descripción',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.exists' => 'La categoría no corresponde al tipo de movimiento seleccionado.',
            'amount.min' => 'El monto debe ser mayor a 0.',
        ];
    }
}
