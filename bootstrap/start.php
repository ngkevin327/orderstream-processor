<?php

$app = new Illuminate\Foundation\Application;

$app->bindInstallPaths(array(
    'app' => __DIR__.'/../app',
    'public' => __DIR__.'/../public',
    'base' => __DIR__.'/..',
    'storage' => __DIR__.'/../app/storage',
));

return $app;
