<?php

class OpsstatusbackfillJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

