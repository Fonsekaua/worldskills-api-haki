<?php

declare(strict_types=1);

namespace App\Requests;

use Haki\Validation\FormRequest;
use Haki\Validation\Rule;

final class AtualizarUsuarioRequest extends FormRequest
{
    public function rules(Rule $rule): array
    {
      return [
            "avatar" => $rule->text()->optional(),
            'nome' => $rule->text()->length(3, 100)->optional(),
            "email" => $rule->email()->length(3,300)->optional(),
            "senha" => $rule->text()->length(8,255)->optional()
        ];
    }
}
