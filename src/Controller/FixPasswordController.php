<?php

namespace App\Controller;

use App\Repository\UserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class FixPasswordController extends AbstractController
{
    #[Route('/fix-password', name: 'fix_password')]
    public function fixPasswords(
        UserRepository $repo,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $em
    ): JsonResponse {
        $users = $repo->findAll();

        foreach ($users as $user) {
            // temporarily set all passwords to '123456'
            $user->setPassword($hasher->hashPassword($user, '123456'));
        }

        $em->flush();

        return new JsonResponse(['message' => 'All user passwords fixed to 123456']);
    }
}