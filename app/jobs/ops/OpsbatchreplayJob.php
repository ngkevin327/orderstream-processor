<?php

class OpsbatchreplayJob
{
    public function fire($job, $payload)
    {
        $job->delete();
    }
}

