<?php

namespace YourName\Validators\Validators;

use Illuminate\Database\Capsule\Manager as Capsule;
use Src\Validator\AbstractValidator;

class UniqueValidator extends AbstractValidator
{
    protected string $message = 'Поле :field должно быть уникальным';

    public function rule(): bool
    {
        if (empty($this->args) || count($this->args) < 2) {
            return false;
        }

        $table = $this->args[0];
        $column = $this->args[1];

        $count = Capsule::table($table)
            ->where($column, $this->value)
            ->count();

        return $count === 0;
    }
}