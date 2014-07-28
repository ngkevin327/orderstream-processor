<?php

class SettlementGapCheckerJob
{
    public function fire($job, $data)
    {
        $job->delete();
    }
}

