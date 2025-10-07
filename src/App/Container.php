<?php

declare(strict_types=1);

use Pimple\Container;
use Pimple\Psr11\Container as Psr11Container;
use Slim\Factory\AppFactory;

// create Pimple container and wrap to PSR-11
$container = new Container();
$psr11 = new Psr11Container($container);

// set container to AppFactory, then create App
AppFactory::setContainer($psr11);
$app = AppFactory::create();

return $app;
