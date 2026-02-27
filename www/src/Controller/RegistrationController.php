<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $email = (string) $request->request->get('email');
            $name = (string) $request->request->get('name');
            $lastName = (string) $request->request->get('lastName');
            $phone = (string) $request->request->get('phone');
            $plain = (string) $request->request->get('password');

            if (empty($email) || empty($plain)) {
                $this->addFlash('error', 'Email and password are required.');
                return $this->redirectToRoute('app_register');
            }

            $user = new User();
            $user->setEmail($email);
            $user->setName($name ?: '');
            $user->setLastName($lastName ?: '');
            $user->setPhoneNumber($phone ?: '');
            $user->setCreatedAt(new \DateTime());
            $user->setIsActive(true);
            $user->setRoles(['ROLE_USER']);

            $hashed = $passwordHasher->hashPassword($user, $plain);
            $user->setPassword($hashed);

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Registration successful. You can now login.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/register.html.twig');
    }
}
