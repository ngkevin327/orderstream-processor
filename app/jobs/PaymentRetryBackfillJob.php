<?php

class PaymentRetryBackfillJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

