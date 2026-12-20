<?php

use Kha2513\Gridphp\gridphp;

require __DIR__ . '/vendor/autoload.php';

gridphp::configurefromfile();
$output = gridphp::helloworld();
