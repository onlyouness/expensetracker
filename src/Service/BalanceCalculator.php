<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\ExpenseRepository;
use App\Repository\IncomeRepository;
use BcMath\Number;

final readonly class BalanceCalculator
{
    public function __construct(
        private IncomeRepository $incomeRepository,
        private ExpenseRepository $expenseRepository,
    ) {}

    public function balanceFor(User $user): string
    {
        $incomes = new Number($this->incomeRepository->findTotalAmounts($user));
        $expenses = new Number($this->expenseRepository->findTotalAmounts($user));

        return (string) ($incomes - $expenses);
    }
}
