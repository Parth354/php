<?php

namespace App\Calculator\Operations;
use App\Calculator\OperationInterface;
use App\Calculator\Exception\DivisionByZeroException;

class DivideOperation implements OperationInterface
{
    public function calculate(float $a , float $b) : float
    {
        if($b === 0.0 ) {
            throw new DivisionByZeroException("Cannot divide by zero");
        }
        return $a / $b;
    }
}