<?php

namespace App\Controller;

use App\Entity\Expense;
use App\Repository\ExpenseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ExpenseController extends AbstractController
{
    #[Route('/expense', name: 'app_expense_index')]
    public function index(ExpenseRepository $expenseRepository) : Response
    {
        $expenses = $expenseRepository->findBy([],['spentAt'=>'DESC']);
        return $this->render('expense/index.html.twig', [
            'expenses' => $expenses
        ]);
    }

    #[Route('/expense/{id}', name: 'app_expense_show', requirements: ['id' => '\d+'])]
    public function show(int $id, ExpenseRepository $expenseRepository): Response
    {
        $expense = $$expenseRepository->find($id);
        if(!$expense){
            throw $this->createNotFoundException('Expense not found');
        }
        return $this->render('expense/show.html.twig', [
            'expense' => $expense,
        ]);
    }
}
