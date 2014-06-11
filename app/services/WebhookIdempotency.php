<?php

class WebhookIdempotency
{
    public function alreadyProcessed($provider, $idempotencyKey)
    {
        $row = DB::table('webhook_events')
            ->where('provider', $provider)
            ->where('idempotency_key', $idempotencyKey)
            ->first();

        return $row !== null && $row->processed_at !== null;
    }

    public function recordReceived($provider, $idempotencyKey, $payloadHash)
    {
        DB::table('webhook_events')->insert(array(
            'provider' => $provider,
            'idempotency_key' => $idempotencyKey,
            'payload_hash' => $payloadHash,
            'created_at' => new DateTime,
            'updated_at' => new DateTime,
        ));
    }

    public function markProcessed($provider, $idempotencyKey)
    {
        DB::table('webhook_events')
            ->where('provider', $provider)
            ->where('idempotency_key', $idempotencyKey)
            ->update(array(
                'processed_at' => new DateTime,
                'updated_at' => new DateTime,
            ));
    }
}
