<?php

require_once __DIR__.'/vendor/autoload.php';

use App\Application;

//Application is created with no dependencies and run() is called. Since run() is empty, this call does nothing.
$app = new Application();
$app->run();
