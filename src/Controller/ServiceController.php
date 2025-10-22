<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
// Déclaration de la classe ServiceController qui hérite d'AbstractController
//question :3. Faites-en sorte d’afficher « service » suivi du nom passé en paramètre. 
final class ServiceController extends AbstractController
{ // Définition de la route avec un paramètre dynamique {name}
    // Quand on accède à /service/quelquechose, la valeur "quelquechose" sera passée à la méthode showService()
    #[Route('/service/{name}', name: 'app_service_show')]
    public function showService(String $name): Response
    {
        // Création et retour d'une réponse HTTP qui affiche "service :" suivi du nom passé dans l'URL
        // Exemple : /service/formation → affichera "service : formation"
    return new Response("service :" . $name);
    }
}
