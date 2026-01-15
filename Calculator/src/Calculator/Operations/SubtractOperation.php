<?php

namespace App\Calculator\Operations;

use App\Calculator\OperationInterface;

class SubtractOperation implements OperationInterface
{
    public function calculate(float $a , float $b) : float
    {
        return $a - $b;
    }
}
