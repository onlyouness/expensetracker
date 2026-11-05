<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ExpenseController extends AbstractController
{
    #[Route('/expense/{id}', name: 'app_expense_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        return $this->render('expense/show.html.twig',[
            'id'=> $id,
            'app_name' => "<strong>Expense APP</strong>"
        ]);
    }
}
