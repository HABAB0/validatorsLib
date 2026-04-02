<?php

namespace habab0\validators\validators;

use Src\Validator\AbstractValidator;

class RequireValidator extends AbstractValidator
{
    protected string $message = 'Поле :field обязательно для заполнения';

    public function rule(): bool
    {
        return $this->value !== null
            && $this->value !== ''
            && trim((string)$this->value) !== '';
    }
}