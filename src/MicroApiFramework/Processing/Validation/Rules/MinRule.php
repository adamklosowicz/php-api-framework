<?php

namespace MicroApiFramework\Processing\Validation\Rules;

use MicroApiFramework\Processing\Validation\ValidationRule;

class MinRule extends ValidationRule {

    public function __construct(
        protected string $name,
        protected string $type,
        protected mixed $expected
    ) {}

    public function validate(array $data): bool {
        if (is_numeric($data[$this->name])) {
            return filter_var($data[$this->name], FILTER_VALIDATE_INT) >= $this->expected;
        }
        if (is_string($data[$this->name])) {
            return mb_strlen($data[$this->name]) >= $this->expected;
        }
        if (is_array($data[$this->name])) {
            return count($data[$this->name]) >= $this->expected;
        }
        return false;
    }

    public function getErrorMsg(): string {
        return "Min length or value is: {$this->expected}";
    }
}