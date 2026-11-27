<?php

namespace MicroApiFramework\Processing\Validation\Rules;

use MicroApiFramework\Processing\Validation\ValidationRule;

class PatternRule extends ValidationRule {

    public function __construct(
        protected string $name,
        protected string $type,
        protected mixed $expected
    ) {}

    public function validate(array $data): bool {
        if (is_string($data[$this->name])) {
            return preg_match($this->expected, $data[$this->name]);
        }
        return false;
    }

    public function getErrorMsg(): string {
        return "Value do not match pattern: {$this->expected}";
    }
}