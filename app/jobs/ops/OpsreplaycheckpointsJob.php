<?php

class OpsreplaycheckpointsJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

