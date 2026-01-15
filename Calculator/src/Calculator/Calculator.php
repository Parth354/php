<?php
namespace App\Calculator;

class Calculator
{
    public function calculate(
        OperationInterface $operation,
        float $a,
        float $b
    ) : float {
        return $operation->calculate($a, $b);
    }
}