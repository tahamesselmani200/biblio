<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Si l’utilisateur est déjà connecté, on le renvoie vers l’accueil
        if ($this->getUser()) {
            return $this->redirectToRoute('home');
        }

        // Erreur de login éventuelle
        $error = $authenticationUtils->getLastAuthenticationError();
        // Dernier identifiant saisi (peut être vide si on ne le stocke pas)
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('login.html.twig', [
            'last_username' => $lastUsername,
            'error'         => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        // Géré automatiquement par Symfony via security.yaml
    }
}
