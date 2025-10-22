<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{//Première consigne → juste créer la méthode showAuthor qui prend name en paramètre, sans la route.
   /* public function showAuthor(string $name): Response
{
    return new Response("Nom de l'auteur : " . $name);
}*/

    
    
    
    //Deuxième consigne → maintenant, on ajoute la route pour que Symfony sache quelle URL appelle cette méthode :
//méthode qui prend en paramétre une variable=>ça veut dire que ta méthode showAuthor() doit pouvoir recevoir un nom depuis l’URL ou depuis l’appel de la fonction.
#[Route('/author/{name}', name: 'app_author_show')]
    public function showAuthor(string $name): Response
    {
        // Affiche directement une réponse contenant le nom de l'auteur
        //. $name:ce . représente la concaténation
        return new Response("Nom de l'auteur : " . $name);
    }



    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }
    
    #[Route('/listauthors', name: 'app_listauthors')]
    public function listauthors(): Response
    {
 $authors = array(
array('id' => 1, 'picture' => '/images/Victor-Hugo.jpg','username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com ', 'nb_books' => 100),
array('id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => ' William Shakespeare', 'email' =>  ' william.shakespeare@gmail.com', 'nb_books' => 200 ),
array('id' => 3, 'picture' => '/images/Taha_Hussein.jpg','username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300),
);





        return $this->render('author/listauthor.html.twig', [
            'listauthors' => $authors,
        ]);
    }
}