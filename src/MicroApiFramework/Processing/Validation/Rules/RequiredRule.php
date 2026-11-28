<?php

namespace MicroApiFramework\Processing\Validation\Rules;

use MicroApiFramework\Processing\Validation\ValidationRule;

class RequiredRule extends ValidationRule {

    public function __construct(
        protected string $name,
        protected string $type,
        protected mixed $expected
    ) {}

    public function validate(mixed $data): bool {
        return $this->expected && isset($data[$this->name]) || !$this->expected;
    }

    public function getErrorMsg(): string {
        return 'Missing required field.';
    }
}