<?php

class ManualReplaySafetyGateJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

