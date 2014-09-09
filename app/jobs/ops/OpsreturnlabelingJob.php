<?php

class OpsreturnlabelingJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

