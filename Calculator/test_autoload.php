<?php

require 'vendor/autoload.php';

use App\Calculator\Exception\DivisionByZeroException;

if (class_exists(DivisionByZeroException::class)) {
    echo "Class found!" . PHP_EOL;
} else {
    echo "Class NOT found!" . PHP_EOL;
}
