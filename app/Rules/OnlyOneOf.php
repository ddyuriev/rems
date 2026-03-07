<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class OnlyOneOf implements ValidationRule
{
    protected array $fields;

    public function __construct(string ...$fields)
    {
        $this->fields = $fields;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $data = request()->all();
        $filledCount = 0;

        foreach ($this->fields as $field) {
            $fieldValue = $data['floor'][$field] ?? null;
            if (!is_null($fieldValue) && $fieldValue !== '') {
                $filledCount++;
            }
        }

        if ($filledCount !== 1) {
            $fail('Должно быть заполнено только одно из полей: ' . implode(', ', $this->fields));
        }
    }
}
