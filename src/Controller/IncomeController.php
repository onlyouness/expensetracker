<?php

namespace App\Controller;

use App\Dto\IncomeFilter;
use App\Entity\Income;
use App\Form\IncomeFormType;
use App\Repository\IncomeRepository;
use App\Security\Voter\IncomeVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// #[IsGranted('ROLE_USER')]
final class IncomeController extends AbstractController
{
    #[Route('/income', name: 'app_income_index')]
    public function index(
        IncomeRepository $incomeRepository,
        #[MapQueryString()] IncomeFilter $filter = new IncomeFilter(),
    ): Response {
        $incomes = $incomeRepository->findByFilter($this->getUser(), $filter);
        $total = $incomeRepository->findTotalAmounts($this->getUser());
        return $this->render('income/index.html.twig', [
            'incomes' => $incomes,
            'total' => $total,
            'filter' => $filter
        ]);
    }

    #[Route('/income/{id}', name: 'app_income_show', requirements: ['id' => '\d+'])]
    #[IsGranted(IncomeVoter::VIEW, 'income')]
    public function show(Income $income): Response
    {
        return $this->render('income/show.html.twig', [
            'income' => $income
        ]);
    }

    #[Route('/income/create', name: 'app_income_create')]
    public function create(Request $request,  EntityManagerInterface $em): Response
    {
        $income = new Income();
        $incomeForm = $this->createForm(IncomeFormType::class, $income);
        $incomeForm->handleRequest($request);
        if ($incomeForm->isSubmitted() && $incomeForm->isValid()) {
            $income->setOwner($this->getUser());
            $em->persist($income);
            $em->flush();
            $this->addFlash('success', 'Income Saved Successfully');
            return $this->redirectToRoute('app_income_index');
        }
        return $this->render('income/create.html.twig', [
            'form' => $incomeForm
        ]);
    }

    #[IsGranted(IncomeVoter::EDIT, 'income')]
    #[Route('/income/edit/{id}', name: 'app_income_edit', requirements: ['id' => '\d+'])]
    public function edit(Income $income, Request $request,  EntityManagerInterface $em): Response
    {
        $incomeForm = $this->createForm(IncomeFormType::class, $income);
        $incomeForm->handleRequest($request);
        if ($incomeForm->isSubmitted() && $incomeForm->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Income Saved Successfully');
            return $this->redirectToRoute('app_income_index');
        }
        return $this->render('income/edit.html.twig', [
            'form' => $incomeForm
        ]);
    }

    #[IsGranted(IncomeVoter::DELETE, 'income')]
    #[Route('income/delete/{id}', name: "app_income_delete", requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Income $income, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $income->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($income);
            $em->flush();
            $this->addFlash('success', 'Income Remove Sucessfully');
        }
        return $this->redirectToRoute('app_income_index');
    }
}
