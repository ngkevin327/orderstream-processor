<?php

class VerifyPaymentJob
{
    public function fire($job, $data)
    {
        $orderId = isset($data['order_id']) ? (int) $data['order_id'] : 0;
        if ($orderId < 1) {
            $job->delete();
            return;
        }

        $policy = new RetryPolicy;
        $attempt = isset($data['attempt']) ? (int) $data['attempt'] : 1;
        $policy->delaySecondsForAttempt($attempt);

        $job->delete();
    }
}
