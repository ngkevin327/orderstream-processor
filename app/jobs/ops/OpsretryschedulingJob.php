<?php

class OpsretryschedulingJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

