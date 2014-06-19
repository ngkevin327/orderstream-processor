<?php

class PaymentWebhookController extends BaseController
{
    public function handle()
    {
        $raw = file_get_contents('php://input');
        $key = Input::header('X-Idempotency-Key', Input::get('idempotency_key'));
        $hash = hash('sha256', $raw);

        $idempotency = new WebhookIdempotency;
        if ($idempotency->alreadyProcessed('payments', $key)) {
            return Response::json(array('status' => 'duplicate'), 200);
        }

        $idempotency->recordReceived('payments', $key, $hash);

        return Response::json(array('status' => 'ok'), 200);
    }
}
