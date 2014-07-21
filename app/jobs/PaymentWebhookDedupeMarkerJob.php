<?php

class PaymentWebhookDedupeMarkerJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

