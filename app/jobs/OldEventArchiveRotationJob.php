<?php

class OldEventArchiveRotationJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

