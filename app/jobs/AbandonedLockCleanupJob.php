<?php

class AbandonedLockCleanupJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

