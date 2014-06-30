<?php

class PaymentCaptureEnqueueJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

