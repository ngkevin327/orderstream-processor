<?php

class OpsslabreachflaggingJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

