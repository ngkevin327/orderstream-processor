<?php

class OpssettlementreviewJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

