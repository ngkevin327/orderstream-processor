<?php

class OpserrordigestingJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

