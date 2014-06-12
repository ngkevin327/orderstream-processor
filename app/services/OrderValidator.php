<?php

class OrderValidator
{
    public function validate(array $payload)
    {
        $errors = array();

        if (empty($payload['external_id'])) {
            $errors[] = 'external_id required';
        }

        if (! isset($payload['total'])) {
            $errors[] = 'total required';
        }

        return $errors;
    }
}
