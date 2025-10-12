<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class AuthorController extends AbstractController
{
    // =========================
    // Array-based methods (for testing without DB)
    // =========================

    #[Route('/listauthors', name: 'list_authors_array')]
    public function listauthors(): Response
    {   
        $authors = [
            ['id' => 1, 'picture' => '/images/Victor-Hugo.jpg','username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com', 'nb_books' => 100],
            ['id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => 'William Shakespeare', 'email' => 'william.shakespeare@gmail.com', 'nb_books' => 200],
            ['id' => 3, 'picture' => '/images/Taha_Hussein.jpg','username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300],
        ];

        return $this->render('author/array.html.twig', [
            'authors' => $authors
        ]);
    }

    #[Route('/authordetails/{id}', name: 'details_authors_array')]
    public function authordetails($id): Response
    {   
        $authors = [
            ['id' => 1, 'picture' => '/images/Victor-Hugo.jpg','username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com', 'nb_books' => 100],
            ['id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => 'William Shakespeare', 'email' => 'william.shakespeare@gmail.com', 'nb_books' => 200],
            ['id' => 3, 'picture' => '/images/Taha_Hussein.jpg','username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300],
        ];

        return $this->render('author/showauthordetails.html.twig', [
            'id' => $id,
            'authors' => $authors
        ]);
    }

    // =========================
    // Doctrine CRUD methods
    // =========================

    #[Route('/authors', name: 'list_authors')]
    public function listAuthorsDB(ManagerRegistry $doctrine): Response
    {
        $authors = $doctrine->getRepository(Author::class)->findAll();

        return $this->render('author/array.html.twig', [
            'authors' => $authors
        ]);
    }

    #[Route('/author/show/{id}', name: 'show_author')]
    public function showAuthor($id, ManagerRegistry $doctrine): Response
    {
        $author = $doctrine->getRepository(Author::class)->find($id);

        if (!$author) {
            throw $this->createNotFoundException("Author not found");
        }

        return $this->render('author/showauthordetails.html.twig', [
            'author' => $author
        ]);
    }

    #[Route('/author/add-static', name: 'add_author_static')]
    public function addAuthorStatic(ManagerRegistry $doctrine): Response
    {
        $em = $doctrine->getManager();

        $author = new Author();
        $author->setUsername('Victor Hugo');
        $author->setEmail('victor.hugo@gmail.com');
        $author->setNbBooks(100);
        $author->setPicture('/images/Victor-Hugo.jpg');

        $em->persist($author);
        $em->flush();

        return $this->redirectToRoute('list_authors');
    }

    #[Route('/author/add', name: 'add_author')]
    public function addAuthor(Request $request, ManagerRegistry $doctrine): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $doctrine->getManager();
            $em->persist($author);
            $em->flush();

            return $this->redirectToRoute('list_authors');
        }

        return $this->render('author/add.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/author/edit/{id}', name: 'edit_author')]
    public function editAuthor($id, Request $request, ManagerRegistry $doctrine): Response
    {
        $author = $doctrine->getRepository(Author::class)->find($id);

        if (!$author) {
            throw $this->createNotFoundException("Author not found");
        }

        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $doctrine->getManager();
            $em->persist($author);
            $em->flush();

            return $this->redirectToRoute('list_authors');
        }

        return $this->render('author/add.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/author/delete/{id}', name: 'delete_author')]
    public function deleteAuthor($id, ManagerRegistry $doctrine): Response
    {
        $em = $doctrine->getManager();
        $author = $doctrine->getRepository(Author::class)->find($id);

        if ($author) {
            $em->remove($author);
            $em->flush();
        }

        return $this->redirectToRoute('list_authors');
    }
}
