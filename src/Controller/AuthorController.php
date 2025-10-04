<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    #[Route('/author/{name}', name: 'app_author')]
    public function index($name): Response
    {
        return $this->render('author/showauthor.html.twig', [
            'name' => $name,
        ]);
    }

    #[Route('/listauthors', name: 'list_authors')]
    public function listauthors(): Response
    {   

        $authors = array(

    array('id' => 1, 'picture' => '/images/Victor-Hugo.jpg','username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com ', 'nb_books' => 100),

    array('id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => 'William Shakespeare', 'email' => 'william.shakespeare@gmail.com', 'nb_books' => 200 ),

    array('id' => 3, 'picture' => '/images/Taha_Hussein.jpg','username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300),

);

        return $this->render('author/array.html.twig', [
            
       'authors' => $authors ]);
    }



     #[Route('/authordetails/{id}', name: 'details_authors')]
    public function authordetails($id): Response
    {   

        $authors = array(

    array('id' => 1, 'picture' => '/images/Victor-Hugo.jpg','username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com ', 'nb_books' => 100),

    array('id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => 'William Shakespeare', 'email' => 'william.shakespeare@gmail.com', 'nb_books' => 200 ),

    array('id' => 3, 'picture' => '/images/Taha_Hussein.jpg','username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300),

);

        return $this->render('author/showauthordetails.html.twig', [
            
       'id' => $id , 'authors' => $authors]);
    }
}

