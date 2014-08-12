<?php

class OpsorderreplayJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

