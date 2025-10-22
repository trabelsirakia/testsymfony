<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\FaculteRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Faculte;


final class FaculteController extends AbstractController
{
    #[Route('/faculte', name: 'app_faculte')]
    public function index(): Response
    {
        return $this->render('faculte/index.html.twig', [
            'controller_name' => 'FaculteController',
        ]);
    }





     #[Route('/showfaculte', name: 'app_showfaculte')]
    
    public function showfaculte(FaculteRepository $faculterepo): Response
    {
        
       $a=$faculterepo->findAll();
        return $this->render('faculte/showfaculte.html.twig', [
          
            'listfaculte' => $a,
        ]);
    }
    

      #[Route('/deletefaculte/{id}', name: 'app_deletefaculte')]
    public function deleteFaculte($id,ManagerRegistry $m,FaculteRepository $faculterepo): Response
    {
        $em=$m->getManager();
        $del=$faculterepo->find($id);
        $em->remove($del);
        $em->flush();
        return $this->redirectToRoute('app_showfaculte');
    }




        



}
