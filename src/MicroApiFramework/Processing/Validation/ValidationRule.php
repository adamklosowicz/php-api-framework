<?php

namespace MicroApiFramework\Processing\Validation;

abstract class ValidationRule {

    public function __construct(
        protected string $name,
        protected string $type,
        protected mixed $expected
    ) {}

    abstract public function validate(array $arr): bool;

    abstract public function getErrorMsg(): string;
}