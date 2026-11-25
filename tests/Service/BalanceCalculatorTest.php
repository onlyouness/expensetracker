<?php

namespace App\Tests\Service;

use App\Entity\User;
use App\Repository\ExpenseRepository;
use App\Repository\IncomeRepository;
use App\Service\BalanceCalculator;
use PHPUnit\Framework\TestCase;

final class BalanceCalculatorTest extends TestCase
{
    public function testBalanceIsIncomesMinusExpenses(): void
    {
        $incomes = $this->createStub(IncomeRepository::class);
        $incomes->method('findTotalAmounts')->willReturn('1000.30');

        $expenses = $this->createStub(ExpenseRepository::class);
        $expenses->method('findTotalAmounts')->willReturn('42.50');

        $balance = (new BalanceCalculator($incomes, $expenses))->balanceFor(new User());

        $this->assertSame('957.80', $balance);
    }

    public function testBalanceCanBeNegative(): void
    {
        $incomes = $this->createStub(IncomeRepository::class);
        $incomes->method('findTotalAmounts')
            ->willReturn('0');

        $expenses = $this->createStub(ExpenseRepository::class);
        $expenses->method('findTotalAmounts')
            ->willReturn('100');

        $balance = (new BalanceCalculator($incomes, $expenses))
            ->balanceFor(new User());

        $this->assertSame('-100', $balance);
    }

    public function testBalanceIsZeroWithNoData():void
    {
         $incomes = $this->createStub(IncomeRepository::class);
        $incomes->method('findTotalAmounts')
            ->willReturn('0');

        $expenses = $this->createStub(ExpenseRepository::class);
        $expenses->method('findTotalAmounts')
            ->willReturn('0');

        $balance = (new BalanceCalculator($incomes, $expenses))
            ->balanceFor(new User());
            
        $this->assertSame('0', $balance);
    }
}
