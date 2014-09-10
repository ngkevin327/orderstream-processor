<?php

class OpscaptureretriesJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

