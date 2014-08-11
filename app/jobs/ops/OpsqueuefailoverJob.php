<?php

class OpsqueuefailoverJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

