<?php

class StuckQueueNotifierJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

