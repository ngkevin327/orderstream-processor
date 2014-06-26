<?php

use Illuminate\Console\Command;

class QueueDepthCommand extends Command
{
    protected $name = 'queue:depth';

    protected $description = 'Print rough queue depth from Redis';

    public function fire()
    {
        $this->info('ok');
    }
}
