<?php
namespace App\Calculator\Tests;

use PHPUnit\Framework\TestCase;
use App\Calculator\Operations\DivideOperation;
use App\Calculator\Exception\DivisionByZeroException;

class DivideOperationTest extends TestCase{
    public function test_division_works() : void
    {
        $operation = new DivideOperation();
        $result = $operation->calculate(10.0,5.0);
        $this->assertSame(2.0,$result);
    }

    public function test_division_by_zero_throws_exception() : void
    {
        $this-> expectException(DivisionByZeroException::class);
        $operation = new DivideOperation();
        $operation->calculate(10,0);
    }
}