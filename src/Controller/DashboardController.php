<?php

namespace App\Controller;

use App\Repository\ExpenseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard_index')]
    #[IsGranted('ROLE_USER')]
    public function index(ExpenseRepository $expenseRepository): Response
    {
        return $this->render('dashboard/index.html.twig', [
            "byCategory" => $expenseRepository->findTotalsByCategory($this->getUser()),
            "total" => $expenseRepository->findTotalAmounts($this->getUser()),
        ]);
    }
}
