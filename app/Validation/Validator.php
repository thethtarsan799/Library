<?php

namespace App\Validation;

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules): array
    {
        $this->errors = []; // IMPORTANT RESET

        foreach ($rules as $field => $ruleSet) {

            $value = $data[$field] ?? null;

            // REQUIRED
            if (($ruleSet['required'] ?? false) && empty($value)) {
                $this->errors[$field] = "$field is required";
                continue;
            }

            // MIN LENGTH
            if (isset($ruleSet['min']) && strlen($value) < $ruleSet['min']) {
                $this->errors[$field] =
                    "$field must be at least {$ruleSet['min']} characters";
            }

            // MAX LENGTH
            if (isset($ruleSet['max']) && strlen($value) > $ruleSet['max']) {
                $this->errors[$field] =
                    "$field must not exceed {$ruleSet['max']} characters";
            }

            // EMAIL VALIDATION
            if (!empty($ruleSet['email']) &&
                !filter_var($value, FILTER_VALIDATE_EMAIL)
            ) {
                $this->errors[$field] = "$field must be a valid email";
            }
        }

        return $this->errors; // ✅ ALWAYS RETURN ARRAY
    }

    public function errors(): array
    {
        return $this->errors;
    }
}