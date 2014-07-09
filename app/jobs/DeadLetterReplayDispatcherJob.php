<?php

class DeadLetterReplayDispatcherJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

