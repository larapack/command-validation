<?php

namespace Larapack\CommandValidation;

trait Validateable
{
    /**
     * Ask for a value until it passes validation.
     *
     * The validator returns true or null when the value is valid. Any other
     * value means it is invalid; a string is shown to the user as a warning.
     *
     * @param callable $method    Asks for the value, eg: fn () => $this->ask('Age?')
     * @param callable $validator Checks the value, eg: fn ($value) => is_numeric($value) ?: 'Not a number.'
     *
     * @return mixed The first valid value.
     */
    protected function validate($method, $validator)
    {
        while (true) {
            $value = $method();

            $result = $validator($value);

            if ($result === true || $result === null) {
                return $value;
            }

            if (is_string($result)) {
                $this->warn($result);
            }
        }
    }
}
