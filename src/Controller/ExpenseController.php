<?php

namespace App\Controller;

use App\Entity\Expense;
use App\Form\ExpenseFormType;
use App\Repository\ExpenseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ExpenseController extends AbstractController
{
    #[Route('/expense', name: 'app_expense_index')]
    public function index(ExpenseRepository $expenseRepository): Response
    {
        $total = $expenseRepository->findTotalAmounts();
        $expenses = $expenseRepository->findBy([], ['spentAt' => 'DESC']);
        return $this->render('expense/index.html.twig', [
            'expenses' => $expenses,
            'total' => $total
        ]);
    }

    #[Route('/expense/create', name: "app_expense_create")]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $expense = new Expense();
        $expenseForm = $this->createForm(ExpenseFormType::class, $expense);
        $expenseForm->handleRequest($request);
        if ($expenseForm->isSubmitted() && $expenseForm->isValid()) {
            $em->persist($expense);
            $em->flush();
            $this->addFlash('success', 'Expense Created Successfully');
            return $this->redirectToRoute('app_expense_index');
        }
        return $this->render('expense/create.html.twig', [
            'form' => $expenseForm,
        ]);
    }

    #[Route('/expense/{id}', name: 'app_expense_show', requirements: ['id' => '\d+'])]
    public function show(int $id, ExpenseRepository $expenseRepository): Response
    {
        $expense = $expenseRepository->find($id);
        if (!$expense) {
            throw $this->createNotFoundException('Expense not found');
        }
        return $this->render('expense/show.html.twig', [
            'expense' => $expense,
        ]);
    }
}
