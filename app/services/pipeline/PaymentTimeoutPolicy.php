<?php

class PaymentTimeoutPolicy
{
    public function handle(array $payload)
    {
        return $payload;
    }
}

