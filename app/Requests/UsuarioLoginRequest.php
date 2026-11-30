<?php

declare(strict_types=1);

namespace App\Requests;

use Haki\Validation\FormRequest;
use Haki\Validation\Rule;

final class UsuarioLoginRequest extends FormRequest
{
    public function rules(Rule $rule): array
    {
        return [
            'email' => $rule->text()->length(3, 300),
            "senha" => $rule->text()->length(8,255)
        ];
    }
}
