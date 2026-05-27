<?php

namespace App\Validation;
class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules): bool
    {
        foreach ($rules as $field => $ruleSet) {

            $value = $data[$field] ?? null;

            // REQUIRED
            if (($ruleSet['required'] ?? false) && empty($value)) {
                $this->errors[$field] = "$field is required";
                continue;
            }

            // MIN LENGTH
            if (!empty($ruleSet['min']) && strlen($value) < $ruleSet['min']) {
                $this->errors[$field] = "$field must be at least {$ruleSet['min']} characters";
            }

            // MAX LENGTH
            if (!empty($ruleSet['max']) && strlen($value) > $ruleSet['max']) {
                $this->errors[$field] = "$field must not exceed {$ruleSet['max']} characters";
            }

            // EMAIL
            if (!empty($ruleSet['email']) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $this->errors[$field] = "$field must be a valid email";
            }
        }

        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}

// class Validator
// {
//     public function validate(array $data, array $rules): array
//     {
//         $errors = [];

//         foreach ($rules as $field => $fieldRules) {

//             $value = $data[$field] ?? null;

//             // ၁။ Required ဖြစ်ပြီး အလွတ်ဖြစ်နေရင် စစ်မယ်
//             if (($fieldRules['required'] ?? false) && empty($value)) {
//                 $errors[$field][] = "$field is required";
//                 continue;
//             }

//             // Array to string conversion မဖြစ်အောင် value က string ဟုတ်မဟုတ် အရင်စစ်ပါမယ်
//             if (is_string($value)) {
                
//                 // ၂။ Minimum Length စစ်မယ်
//                 if (isset($fieldRules['min']) && strlen($value) < $fieldRules['min']) {
//                     $errors[$field][] = "$field must be at least {$fieldRules['min']} characters";
//                 }

//                 // ၃။ Maximum Length စစ်မယ်
//                 if (isset($fieldRules['max']) && strlen($value) > $fieldRules['max']) {
//                     $errors[$field][] = "$field must be less than {$fieldRules['max']} characters";
//                 }
                
//             } elseif (!empty($value)) {
//                 // အကယ်၍ value က string မဟုတ်ဘဲ array ကြီး ဝင်လာခဲ့ရင် error ပြပေးဖို့
//                 $errors[$field][] = "$field contains invalid data";
//                 continue;
//             }

//             // ၄။ Email Format မှန်မမှန် စစ်မယ်
//             if (($fieldRules['email'] ?? false) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
//                 $errors[$field][] = "$field must be valid email";
//             }
//         }

//         return $errors;
//     }
// }