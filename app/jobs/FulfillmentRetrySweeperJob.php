<?php

class FulfillmentRetrySweeperJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

