<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ExpenseController extends AbstractController
{
    #[Route('/expense/{id}',name:'expense_show',requirements: ['id' => '\d+'])]
    public function show(int $id) : Response
    {
        return new Response("<h1>Expense Number $id </h1>");
    }
}