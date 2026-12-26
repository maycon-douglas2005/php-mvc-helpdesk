<?php

declare(strict_types=1);

namespace Core;

final class Validator
{
    /**
     * @param array<string, mixed> $data
     * @param array<string, list<string>> $rules
     * @return array<string, list<string>>
     */
    public static function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;
            $isMissing = !array_key_exists($field, $data)
                || $value === null
                || (is_string($value) && trim($value) === '')
                || (is_array($value) && $value === []);

            if (in_array('required', $fieldRules, true) && $isMissing) {
                $errors[$field][] = 'Campo obrigatório.';
                continue;
            }

            if ($isMissing) {
                continue;
            }

            foreach ($fieldRules as $rule) {
                if ($rule === 'required') {
                    continue;
                }

                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

                switch ($name) {
                    case 'string':
                        if (!is_string($value)) {
                            $errors[$field][] = 'Deve ser um texto.';
                        }
                        break;

                    case 'int':
                        if (!is_int($value)) {
                            $errors[$field][] = 'Deve ser um número inteiro.';
                        }
                        break;

                    case 'boolean':
                        if (!is_bool($value)) {
                            $errors[$field][] = 'Deve ser booleano (true ou false).';
                        }
                        break;

                    case 'email':
                        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
                            $errors[$field][] = 'E-mail inválido.';
                        }
                        break;

                    case 'min':
                        $min = (int) $param;
                        if (is_string($value) && mb_strlen($value) < $min) {
                            $errors[$field][] = "Deve ter no mínimo {$min} caracteres.";
                        } elseif (is_int($value) && $value < $min) {
                            $errors[$field][] = "Deve ser no mínimo {$min}.";
                        }
                        break;

                    case 'max':
                        $max = (int) $param;
                        if (is_string($value) && mb_strlen($value) > $max) {
                            $errors[$field][] = "Deve ter no máximo {$max} caracteres.";
                        } elseif (is_int($value) && $value > $max) {
                            $errors[$field][] = "Deve ser no máximo {$max}.";
                        }
                        break;

                    case 'in':
                        $allowed = explode(',', (string) $param);
                        if ((!is_string($value) && !is_int($value)) || !in_array((string) $value, $allowed, true)) {
                            $errors[$field][] = 'Valor permitido: ' . implode(', ', $allowed) . '.';
                        }
                        break;
                }
            }
        }

        return $errors;
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, list<string>> $rules
     */
    public static function validateOrFail(array $data, array $rules): void
    {
        $errors = self::validate($data, $rules);
        if ($errors !== []) {
            throw new HttpException('Dados inválidos.', 422, ['fields' => $errors]);
        }
    }
}
