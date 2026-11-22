<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryFormType;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class CategoryController extends AbstractController
{
    #[Route('/category', name: 'app_category_index')]
    public function index(CategoryRepository $categoryRepository): Response
    {
        return $this->render('category/index.html.twig', [
            'categories' => $categoryRepository->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/category/create', name: "app_category_create")]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $category = new Category();
        $categoryForm = $this->createForm(CategoryFormType::class, $category);
        $categoryForm->handleRequest($request);
        if ($categoryForm->isSubmitted() && $categoryForm->isValid()) {
            $em->persist($category);
            $em->flush();
            $this->addFlash('success', 'Category Added Successfully');
            return $this->redirectToRoute('app_category_index');
        }

        return $this->render("category/create.html.twig", [
            'form' => $categoryForm
        ]);
    }

    #[Route('/category/{id}', name: "app_category_show", requirements: ['id' => '\d+'])]
    public function show(Category $category): Response
    {
        return $this->render('category/show.html.twig', [
            'category' => $category
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/category/edit/{id}', name: 'app_category_edit', requirements: ['id' => '\d+'])]
    public function edit(Category $category, Request $request, EntityManagerInterface $em): Response
    {
        $categoryForm = $this->createForm(CategoryFormType::class, $category);
        $categoryForm->handleRequest($request);
        if ($categoryForm->isSubmitted() && $categoryForm->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Category Edited Successfully');
            return $this->redirectToRoute('app_category_index');
        }

        return $this->render("category/edit.html.twig", [
            'form' => $categoryForm
        ]);
    }

    #[Route('/category/delete/{id}', name: 'app_category_delete', requirements: ['id' => '\d+'], methods: 'POST')]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Category $category, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $category->getId(), $request->request->get('_token'))) {
            $em->remove($category);
            $em->flush();
            $this->addFlash('success', 'Category Deleted Successfully');
        }
        return $this->redirectToRoute('app_category_index');
    }
}
