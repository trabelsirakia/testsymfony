<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\DepartementRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Departement;
use App\Form\DepartementType;


final class DepartementController extends AbstractController
{
    #[Route('/departement', name: 'app_departement')]
    public function index(): Response
    {
        return $this->render('departement/index.html.twig', [
            'controller_name' => 'DepartementController',
        ]);
    }

  #[Route('/showdepartement', name: 'app_showdepartement')]
    public function showdepartement(DepartementRepository $departementrepo): Response
    {
        
       $a=$departementrepo->findAll();
        return $this->render('departement/showdepartement.html.twig', [
            'listdepartement' => $a,
        ]);
    }





       #[Route('/updateformdepartement/{id}', name: 'app_updatedepartement')]
    public function updateformdepartement($id, Request $req, ManagerRegistry $m,DepartementRepository $Departementrepo): Response
    {
        $em=$m->getManager();
        //création d'une instance
        $r=$Departementrepo->find($id);
        if (!$r) {
    throw $this->createNotFoundException('Le Departement demandé n’existe pas.');
}
        $form=$this->createForm(DepartementType::class,$r);
        $form->handleRequest($req);
    if($form->isSubmitted() && $form->isValid()){
    
        //$em->persist($r);
        $em->flush();
        return $this->redirectToRoute('app_showdepartement');
    }
        return $this->render('book/updatefordepartement.html.twig', [
            'f' => $form,
        ]);
    }
       
}

