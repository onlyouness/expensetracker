<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_registration_register')]
    public function index(Request $request,UserPasswordHasherInterface $hasher,EntityManagerInterface $em): Response
    {
        $user = new User();
        $registrationForm = $this->createForm(RegistrationFormType::class,$user);
        $registrationForm->handleRequest($request);
        if($registrationForm->isSubmitted() && $registrationForm->isValid()){
            $plain = $registrationForm->get('plainPassword')->getData();
            $user->setPassword($hasher->hashPassword($user,$plain));
            $em->persist($user);
            $em->flush();
            $this->addFlash('success',"User registered with success");
            return $this->redirectToRoute('app_expense_index');
        }
        return $this->render('registration/index.html.twig', [
            'form' => $registrationForm,
        ]);
    }
}
