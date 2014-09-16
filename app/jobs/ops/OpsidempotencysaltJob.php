<?php

class OpsidempotencysaltJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

