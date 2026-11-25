<?php

namespace App\Controller;

use App\Dto\ExpenseFilter;
use App\Entity\Expense;
use App\Form\ExpenseFormType;
use App\Repository\CategoryRepository;
use App\Repository\ExpenseRepository;
use App\Security\Voter\ExpenseVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class ExpenseController extends AbstractController
{
    #[Route('/expense', name: 'app_expense_index')]
    public function index(
        ExpenseRepository $expenseRepository,
        CategoryRepository $categoryRepository,
        #[MapQueryString()] ExpenseFilter $filter = new ExpenseFilter(),
    ): Response {
        $total = $expenseRepository->findTotalAmounts($this->getUser());

        return $this->render('expense/index.html.twig', [
            'expenses' => $expenseRepository->findByFilter($this->getUser(), $filter),
            'categories' => $categoryRepository->findBy([], ['name' => 'ASC']),
            'filter' => $filter,
            'total' => $total
        ]);
    }

    #[Route('/expense/{id}', name: 'app_expense_show', requirements: ['id' => '\d+'])]
    #[IsGranted(ExpenseVoter::VIEW, subject: "expense")]
    public function show(Expense $expense): Response
    {
        return $this->render('expense/show.html.twig', [
            'expense' => $expense,
        ]);
    }


    #[Route('/expense/create', name: "app_expense_create")]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $expense = new Expense();
        $expenseForm = $this->createForm(ExpenseFormType::class, $expense);
        $expenseForm->handleRequest($request);
        if ($expenseForm->isSubmitted() && $expenseForm->isValid()) {
            $expense->setOwner($this->getUser());
            $em->persist($expense);
            $em->flush();
            $this->addFlash('success', 'Expense Created Successfully');
            return $this->redirectToRoute('app_expense_index');
        }
        return $this->render('expense/create.html.twig', [
            'form' => $expenseForm,
        ]);
    }

    #[IsGranted(ExpenseVoter::EDIT, subject: "expense")]
    #[Route('/expense/edit/{id}', name: 'app_expense_edit', requirements: ['id' => '\d+'])]
    public function edit(Expense $expense, Request $request, EntityManagerInterface $em): Response
    {
        $expenseForm = $this->createForm(ExpenseFormType::class, $expense);
        $expenseForm->handleRequest($request);
        if ($expenseForm->isSubmitted() && $expenseForm->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Expense Edited Successfully');
            return $this->redirectToRoute('app_expense_index');
        }
        return $this->render('expense/edit.html.twig', [
            'form' => $expenseForm,
        ]);
    }


    #[IsGranted(ExpenseVoter::DELETE, subject: 'expense')]
    #[Route('/expense/delete/{id}', name: 'app_expense_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Expense $expense, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $expense->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($expense);
            $em->flush();
            $this->addFlash('success', 'Expense deleted');
        }
        return $this->redirectToRoute('app_expense_index');
    }
}
