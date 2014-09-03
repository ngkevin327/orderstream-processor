<?php

class OpsstalelockpurgeJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

