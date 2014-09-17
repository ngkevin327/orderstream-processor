<?php

class OpssplitpackingJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

