<?php

namespace App\Http\Requests;

use App\Models\Compromisso;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request que centraliza a validação dos dados de Compromisso.
 * Substitui o método validar() da classe Compromisso original.
 */
class CompromissoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo'    => ['required', 'string', 'max:120'],
            'data'      => ['required', 'date_format:Y-m-d'],
            'horario'   => ['required', 'date_format:H:i'],
            'categoria' => ['nullable', 'in:' . implode(',', Compromisso::CATEGORIAS)],
            'descricao' => ['nullable', 'string', 'max:600'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required'    => 'Título é obrigatório.',
            'titulo.max'         => 'Título pode ter no máximo 120 caracteres.',
            'data.required'      => 'Data é obrigatória.',
            'data.date_format'   => 'Data deve estar no formato AAAA-MM-DD.',
            'horario.required'   => 'Horário é obrigatório.',
            'horario.date_format'=> 'Horário deve estar no formato HH:MM.',
            'categoria.in'       => 'Categoria inválida. Use: trabalho, saude, pessoal ou outro.',
        ];
    }
}
