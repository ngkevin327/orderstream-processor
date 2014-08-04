<?php

class FailedDispatchReplayJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

