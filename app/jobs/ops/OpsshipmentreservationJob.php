<?php

class OpsshipmentreservationJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

