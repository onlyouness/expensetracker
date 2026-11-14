<?php

namespace App\Controller;

use App\Repository\ExpenseRepository;
use App\Service\BalanceCalculator;
use BcMath\Number;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard_index')]
    #[IsGranted('ROLE_USER')]
    public function index(ExpenseRepository $expenseRepository,BalanceCalculator $balanceCalculator): Response
    {
        $total = $expenseRepository->findTotalAmounts($this->getUser());
        $rows = $expenseRepository->findTotalsByCategory($this->getUser());
        $totalNumber = new Number($total);
        foreach ($rows as $i => $row) {
            $rows[$i]['share'] = $totalNumber == 0
                ? '0'
                : (string) (new Number($row['total']) * 100 / $totalNumber)->round(1);
        }
        return $this->render('dashboard/index.html.twig', [
            "rows" => $rows,
            "total" => $total,
            'balance' => $balanceCalculator->balanceFor($this->getUser()),
        ]);
    }
}
