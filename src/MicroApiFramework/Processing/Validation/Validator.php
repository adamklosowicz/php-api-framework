<?php

namespace MicroApiFramework\Processing\Validation;

use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Processing\Validation\Rules\MaxRule;
use MicroApiFramework\Processing\Validation\Rules\MinRule;
use MicroApiFramework\Processing\Validation\Rules\RequiredRule;
use MicroApiFramework\Processing\Validation\Rules\TypeRule;

class Validator {

    static protected array $rules = [
        'required' => RequiredRule::class, // needs to be first!
        'type' => TypeRule::class,
        'min' => MinRule::class,
        'max' => MaxRule::class
    ];

    static public function validate(array $fields, array $data, string $fieldsType = "query"): void {
        $errors = [];

        foreach ($fields as $field) {
            $name = $field['name'];
            $type = $field['type'] ?? 'string';

            foreach (self::$rules as $rule => $validatorClass) {
                if (isset($field[$rule])) {
                    $validator = new $validatorClass($name, $type, $field[$rule]);

                    if (!$validator->validate($data)) {
                        $errors[$name] = $validator->getErrorMsg();
                        break;
                    }
                }
                if (!isset($data[$name])) {
                    break; // means that the field is optional and was not provided
                }
            }
        }
        if (!empty($errors)) {
            throw new ResponseException(
                errorMsg: "Fix issues whith listed fields ({$fieldsType})!",
                issues: $errors,
                statusCode: HttpStatus::UNPROCESSABLE_ENTITY
            );
        }
    }
}