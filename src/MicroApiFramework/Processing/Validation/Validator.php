<?php

namespace MicroApiFramework\Processing\Validation;

use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Processing\Validation\Rules\MaxRule;
use MicroApiFramework\Processing\Validation\Rules\MinRule;
use MicroApiFramework\Processing\Validation\Rules\PatternRule;
use MicroApiFramework\Processing\Validation\Rules\RequiredRule;
use MicroApiFramework\Processing\Validation\Rules\TypeRule;

class Validator {

    protected static array $orderedRuleMap = [
        'required' => RequiredRule::class, // has to be first!
        'type' => TypeRule::class,
        'min' => MinRule::class,
        'max' => MaxRule::class,
        'pattern' => PatternRule::class
    ];

    public static function validate(array $fields, array $data, string $fieldsType = 'query'): void {
        $issues = [];
        $i = 0;

        foreach ($fields as $field) {
            if (!isset($field['name'])) {
                throw new ResponseException(
                    debugMsg: "Mandatory property 'name' is missing for field[{$i}] in {$fieldsType}!",
                );
            }
            $name = $field['name'];
            $type = $field['type'] ?? 'string';

            foreach (self::$orderedRuleMap as $rule => $class) {
                if (isset($field[$rule])) {
                    $validator = new $class($name, $type, $field[$rule]);

                    if (!$validator->validate($data)) {
                        $issues[$name] = $validator->getErrorMsg();
                        break;
                    }
                }
                if (!isset($data[$name])) {
                    break; // means that the field is optional and was not provided
                }
            }
            $i++;
        }
        if (!empty($issues)) {
            throw new ResponseException(
                errorMsg: "Fix issues whith listed fields ({$fieldsType})!",
                issues: $issues,
                statusCode: HttpStatus::UNPROCESSABLE_ENTITY
            );
        }
    }
}