<?php

class QueueLagSamplerJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

