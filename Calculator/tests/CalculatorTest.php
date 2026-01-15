<?php
use PHPUnit\Framework\TestCase;
use App\Calculator\Calculator;
use App\Calculator\Operations\AddOperation;

class CalculatorTest extends TestCase
{
    public function test_calculator_executes_operation(): void 
    {
        $calculator = new Calculator();
        $operation = new AddOperation();

        $result = $calculator->calculate($operation , 10 , 3.4442);

        $this->assertSame(13.4442, $result);
    }
}