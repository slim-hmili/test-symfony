<?php

namespace App\Controller;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\BatimentNomPrenom;
use App\Repository\BatimentNomPrenomRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\FormType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BatimentSlimHmiliController extends AbstractController
{
    #[Route('/batiment/slim/hmili', name: 'app_batiment_slim_hmili')]
    public function index(): Response
    {
        return $this->render('batiment_slim_hmili/index.html.twig', [
            'controller_name' => 'BatimentSlimHmiliController',
        ]);
    }
  
    #[Route('/batiment/list', name: 'app_slim_list')]
    public function list(BatimentNomPrenomRepository $Repository): Response
    {   
        $batiment = $Repository->findAll();
        return $this->render('author/list.html.twig', [
            'batiments' => $batiment,
        ]);
    }
    #[Route('/slim/details/{id}', name: 'app_slim_details')]
    public function details($id, BatimentNomPrenomRepository $Repository): Response{
        /*$author= null;
        foreach ($this->authors as $a) {
            if($a['id'] == $id){
                $author = $a;
                break;
            }
        }*/
        $batiment = $Repository->find($id);
        return $this->render('author/details.html.twig', [
            "batiment" => $batiment,
            "title" => "batiment Details",
        ]);
    }
    #[Route('/batiment/create', name:'app_slim_create')]
    public function createAuthor(Request $request, EntityManagerInterface $em){
        $batiment = new BatimentNomPrenom();
        //$author->setEmail('test@gmail.commmm');
        $form= $this->createForm(FormType::class, $batiment);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->persist($batiment);
            $em->flush();
            return $this->redirectToRoute('app_slim_list');
        }
        return $this->render('author/form.html.twig', [
            "title" => "Create batiment",
            "form" => $form
        ]);
    }
    #[Route('/batiment/delete/{id}', name:'app_slim_delete')]
    public function deleteAuthor($id, EntityManagerInterface $em, BatimentNomPrenomRepository $Repository){
        $batiment = $Repository->find($id);
        $em->remove($batiment);
        $em->flush();
        return $this->redirectToRoute('app_slim_list');
        //dd("Author Deleted");
    }
    #[Route('/batiment/update/{id}', name:'app_slim_update')]
    public function updateAuthor($id, Request $request, BatimentNomPrenomRepository $Repository, EntityManagerInterface $em){
        $batiment = $Repository->find($id);
        //$author->setEmail('test@gmail.commmm');
        $form= $this->createForm(FormType::class, $batiment);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            //$em->persist($author);
            $em->flush();
            return $this->redirectToRoute('app_slim_list');
        }
        return $this->render('author/form.html.twig', [
            "title" => "Update batiment",
            "form" => $form
        ]);
    }
}
