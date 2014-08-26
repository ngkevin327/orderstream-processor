<?php

class OpstokenrefreshJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

