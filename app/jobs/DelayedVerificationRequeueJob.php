<?php

class DelayedVerificationRequeueJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

