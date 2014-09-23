<?php

class OpsopsdashboardfeedJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

