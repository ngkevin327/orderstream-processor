<?php

class OpstimeoutfallbackJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

