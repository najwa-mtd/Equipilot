<?php

namespace App\Controller;

use App\Entity\Tache;
use App\Form\TacheType;
use App\Repository\TacheRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/tache')]
final class TacheController extends AbstractController
{
    #[Route(name: 'app_tache_index', methods: ['GET'])]
   public function index(Request $request, TacheRepository $tacheRepository): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
    $taches = $tacheRepository->findAll();
    } else {
    /** @var \App\Entity\User $user */
    $user = $this->getUser();
    $taches = $tacheRepository->createQueryBuilder('t')
        ->join('t.projet', 'p')
        ->where('p.equipe = :equipe')
        ->setParameter('equipe', $user->getEquipe())
        ->getQuery()->getResult();
     }
       $statut = $request->query->getString('statut');
    $priorite = $request->query->getString('priorite');

    $taches = array_filter($taches, fn($t) =>
    ($statut === '' || $t->getStatut() === $statut)
    && ($priorite === '' || $t->getPriorite() === $priorite)
    );
       return $this->render('tache/index.html.twig', ['taches' => $taches]);
        
    }
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/new', name: 'app_tache_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $tache = new Tache();
        $form = $this->createForm(TacheType::class, $tache);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($tache);
            $entityManager->flush();

            return $this->redirectToRoute('app_tache_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('tache/new.html.twig', [
            'tache' => $tache,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_tache_show', methods: ['GET'])]
    public function show(Tache $tache): Response
    {   /** @var \App\Entity\User $user */
    $user = $this->getUser();

    if (!$this->isGranted('ROLE_ADMIN') && $tache->getProjet()->getEquipe() !== $user->getEquipe()) {
    throw $this->createAccessDeniedException();
    }
        return $this->render('tache/show.html.twig', [
            'tache' => $tache,
        ]);
    }
    
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id}/edit', name: 'app_tache_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Tache $tache, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TacheType::class, $tache);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_tache_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('tache/edit.html.twig', [
            'tache' => $tache,
            'form' => $form,
        ]);
    }
    
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id}', name: 'app_tache_delete', methods: ['POST'])]
    public function delete(Request $request, Tache $tache, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$tache->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($tache);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_tache_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/statut', name: 'app_tache_statut', methods: ['POST'])]
public function statut(Request $request, Tache $tache, EntityManagerInterface $em): Response
{
    if (!$this->isGranted('ROLE_ADMIN') && $tache->getUtilisateur() !== $this->getUser()) {
        throw $this->createAccessDeniedException();
    }
    $statut = $request->getPayload()->getString('statut');
    if ($this->isCsrfTokenValid('statut'.$tache->getId(), $request->getPayload()->getString('_token'))
        && in_array($statut, ['à faire', 'en cours', 'terminée'], true)) {
        $tache->setStatut($statut);
        $em->flush();
    }
    return $this->redirectToRoute('app_tache_show', ['id' => $tache->getId()]);
}
}
