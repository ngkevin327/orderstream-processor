<?php

class OpscarrierfallbackJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

