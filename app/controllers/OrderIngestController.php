<?php

class OrderIngestController extends BaseController
{
    public function store()
    {
        $payload = Input::json()->all();

        if (empty($payload)) {
            return Response::json(array('error' => 'empty payload'), 400);
        }

        $validator = new OrderValidator;
        $errors = $validator->validate($payload);
        if (count($errors) > 0) {
            return Response::json(array('errors' => $errors), 422);
        }

        $orderId = isset($payload['order_id']) ? (int) $payload['order_id'] : 0;
        Queue::push('VerifyPaymentJob@fire', array('order_id' => $orderId));

        return Response::json(array('status' => 'accepted'), 202);
    }
}
