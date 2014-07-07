<?php

class StaleAuthorizationCleanupJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

