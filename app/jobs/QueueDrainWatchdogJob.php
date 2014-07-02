<?php

class QueueDrainWatchdogJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

