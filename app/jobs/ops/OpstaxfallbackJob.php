<?php

class OpstaxfallbackJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

