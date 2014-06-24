<?php

return array(
    'default' => 'redis',
    'connections' => array(
        'sync' => array('driver' => 'sync'),
        'redis' => array(
            'driver' => 'redis',
            'queue' => 'orders',
            'expire' => 60,
            'host' => getenv('REDIS_HOST') ?: '127.0.0.1',
            'port' => getenv('REDIS_PORT') ?: 6379,
            'database' => 0,
        ),
        'rabbitmq' => array(
            'driver' => 'rabbitmq',
            'queue' => 'fulfillment',
            'host' => getenv('RABBITMQ_HOST') ?: '127.0.0.1',
            'port' => getenv('RABBITMQ_PORT') ?: 5672,
        ),
        'failed' => array(
            'driver' => 'database',
            'database' => 'mysql',
            'table' => 'failed_jobs',
        ),
    ),
);
