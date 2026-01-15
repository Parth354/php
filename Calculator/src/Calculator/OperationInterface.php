<?php
namespace App\Calculator;

interface OperationInterface
{
    public function calculate(float $a , float $b): float;
}