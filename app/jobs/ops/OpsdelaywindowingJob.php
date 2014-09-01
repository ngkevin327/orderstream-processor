<?php

class OpsdelaywindowingJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

