<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/books')]
class AdminBookController extends AbstractController
{
    #[Route('/', name: 'admin_books_index')]
    public function index(BookRepository $bookRepository): Response
    {
        return $this->render('admin/index.html.twig', [
            'books' => $bookRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'admin_books_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $book = new Book();
        $book->setIsActive(true);
        $book->setCreatedAt(new \DateTimeImmutable());
        $book->setAvailableCopies(0);
        $book->setTotalCopies(0);

        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $file */
            $file = $form->get('coverFile')->getData();

            if ($file) {
                $filename = uniqid('cover_') . '.' . $file->guessExtension();
                $file->move(
                    $this->getParameter('kernel.project_dir') . '/public/uploads/covers',
                    $filename
                );
                $book->setCoverUrl('/uploads/covers/' . $filename);
            }

            $em->persist($book);
            $em->flush();

            $this->addFlash('success', 'Livre ajouté avec succès.');

            return $this->redirectToRoute('admin_books_index');
        }

        return $this->render('admin/form.html.twig', [
            'form'  => $form->createView(),
            'title' => 'Nouveau livre',
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_books_edit')]
    public function edit(Book $book, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        $oldCover = $book->getCoverUrl();

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $file */
            $file = $form->get('coverFile')->getData();

            if ($file) {
                $filename = uniqid('cover_') . '.' . $file->guessExtension();
                $file->move(
                    $this->getParameter('kernel.project_dir') . '/public/uploads/covers',
                    $filename
                );
                $book->setCoverUrl('/uploads/covers/' . $filename);
            } else {
                // On garde l'ancienne couverture si aucune nouvelle n'est uploadée
                $book->setCoverUrl($oldCover);
            }

            $em->flush();
            $this->addFlash('success', 'Livre mis à jour.');

            return $this->redirectToRoute('admin_books_index');
        }

        return $this->render('admin/form.html.twig', [
            'form'  => $form->createView(),
            'title' => 'Modifier le livre',
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_books_delete', methods: ['POST'])]
    public function delete(Book $book, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete_book_' . $book->getId(), $request->request->get('_token'))) {
            $em->remove($book);
            $em->flush();

            $this->addFlash('success', 'Livre supprimé.');
        }

        return $this->redirectToRoute('admin_books_index');
    }
}
