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
    public function index(Request $request,ExpenseRepository $expense,EntityManagerInterface $em) : Response
    {
        if($request->query->has('create')){
            $expenseObject = new Expense();
            $expenseObject->setDescription('Parking')
            ->setAmount('23.00')
            ->setSpentAt(new \DateTimeImmutable());
            $em->persist($expenseObject);
            $em->flush();
            
        }
        $expenses = $expense->findBy([],['spentAt'=>'DESC']);
        // $expenses = $expense->findByAmountAtMost(25);
        return $this->render('expense/index.html.twig', [
            'expenses' => $expenses
        ]);
    }

    #[Route('/expense/{id}', name: 'app_expense_show', requirements: ['id' => '\d+'])]
    public function show(int $id, ExpenseRepository $expenseRepository): Response
    {
        $expense = $$expenseRepository->find($id);
        if(!$expense){
            $this->addFlash('error','This expense do not exists');
            return $this->redirectToRoute('app_expense_index');
        }
        return $this->render('expense/show.html.twig', [
            'expense' => $expense,
        ]);
    }
}
