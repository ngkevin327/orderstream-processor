<?php

class PaymentGatewayClient
{
    public function fetchAuthorization($transactionId)
    {
        if ($transactionId === '') {
            return null;
        }

        return array('status' => 'authorized');
    }
}
