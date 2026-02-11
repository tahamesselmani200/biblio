<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Entity\Book;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ReservationController extends AbstractController
{
    #[Route('/book/{id}', name: 'book_show', requirements: ['id' => '\d+'])]
    public function show(Book $book): Response
    {
        if (!$book->isActive()) {
            throw $this->createNotFoundException();
        }

        return $this->render('reservation/show.html.twig', [
            'book' => $book,
        ]);
    }

    #[Route('/book/{id}/reserve', name: 'book_reserve', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function reserve(
        Book $book,
        EntityManagerInterface $em
    ): Response {
        if (!$book->isActive() || $book->getAvailableCopies() <= 0) {
            $this->addFlash('danger', 'Aucun exemplaire disponible pour ce livre.');
            return $this->redirectToRoute('book_show', ['id' => $book->getId()]);
        }

        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        $reservation = new Reservation();
        $reservation->setUser($user);
        $reservation->setBook($book);

        // Exemple : durée du prêt = 14 jours
        $dueDate = (new \DateTimeImmutable())->modify('+14 days');
        $reservation->setDueDate($dueDate);

        // On décrémente le nombre d'exemplaires dispo
        $book->setAvailableCopies($book->getAvailableCopies() - 1);

        $em->persist($reservation);
        $em->flush();

        $this->addFlash('success', 'Livre réservé avec succès !');

        return $this->redirectToRoute('my_reservations');
    }

    #[Route('/mes-reservations', name: 'my_reservations')]
    #[IsGranted('ROLE_USER')]
    public function myReservations(ReservationRepository $reservationRepository): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        $reservations = $reservationRepository->findBy(
            ['user' => $user],
            ['reservedAt' => 'DESC']
        );

        return $this->render('reservation/my_reservations.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/reservation/{id}/cancel', name: 'reservation_cancel', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function cancel(
        Reservation $reservation,
        EntityManagerInterface $em
    ): Response {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if ($reservation->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }

        if ($reservation->getStatus() === 'cancelled' || $reservation->getStatus() === 'returned') {
            $this->addFlash('info', 'Cette réservation est déjà clôturée.');
            return $this->redirectToRoute('my_reservations');
        }

        $reservation->setStatus('cancelled');

        $book = $reservation->getBook();
        if ($book) {
            $book->setAvailableCopies($book->getAvailableCopies() + 1);
        }

        $em->flush();

        $this->addFlash('success', 'Réservation annulée.');

        return $this->redirectToRoute('my_reservations');
    }
}
