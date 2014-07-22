<?php

class MissingItemAlertDispatchJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

