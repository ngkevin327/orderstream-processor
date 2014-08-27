<?php

class OpserrorclassificationJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

