<?php

namespace MicroApiFramework\Processing\Validation\Rules;

use MicroApiFramework\Processing\Validation\ValidationRule;

class TypeRule extends ValidationRule {

    public function __construct(
        protected string $name,
        protected string $type,
        protected mixed $expected
    ) {}

    public function validate(array $data): bool {
        if ($this->type == 'string' && is_string($data[$this->name])) {
            return true;
        }
        if ($this->type == 'int' && filter_var($data[$this->name], FILTER_VALIDATE_INT)) {
            return true;
        }
        if ($this->type == 'float' && is_float($data[$this->name])) {
            return true;
        }
        if ($this->type == 'bool' && is_bool($data[$this->name])) {
            return true;
        }
        if ($this->type == 'array' && is_array($data[$this->name])) {
            return true;
        }
        return false;
    }

    public function getErrorMsg(): string {
        return "Expected type is {$this->expected}";
    }
}