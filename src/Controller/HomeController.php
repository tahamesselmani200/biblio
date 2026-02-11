<?php

namespace App\Controller;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(Request $request, BookRepository $bookRepository): Response
    {
        $q = $request->query->get('q');
        $books = $bookRepository->searchActiveBooks($q);

        return $this->render('home/index.html.twig', [
            'books' => $books,
            'q'     => $q,
        ]);
    }
}
