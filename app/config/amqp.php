<?php

return array(
    'host' => getenv('RABBITMQ_HOST') ?: '127.0.0.1',
    'port' => getenv('RABBITMQ_PORT') ?: 5672,
    'user' => getenv('RABBITMQ_USER') ?: 'guest',
    'password' => getenv('RABBITMQ_PASSWORD') ?: 'guest',
    'vhost' => getenv('RABBITMQ_VHOST') ?: '/',
);
