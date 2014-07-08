<?php

class WebhookReplayAuditJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

