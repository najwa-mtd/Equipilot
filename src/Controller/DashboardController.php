<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\TacheRepository;

final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]   //nickname of dashboard page is app_dashboard
    public function index(TacheRepository $repo): Response
{
    /** @var \App\Entity\User $user */
    $user = $this->getUser();
    $taches = $this->isGranted('ROLE_ADMIN') ? $repo->findAll() : $repo->createQueryBuilder('t')
        ->join('t.projet', 'p')->where('p.equipe = :equipe')
        ->setParameter('equipe', $user->getEquipe())->getQuery()->getResult();
    $compteurs = ['à faire' => 0, 'en cours' => 0, 'terminée' => 0];
    $retards = [];
    foreach ($taches as $t) {
        $compteurs[$t->getStatut()]++;
        if ($t->getDateLimite() && $t->getDateLimite() < new \DateTime('today') && $t->getStatut() !== 'terminée') {
            $retards[] = $t;
        }
    }
    return $this->render('dashboard/index.html.twig', ['compteurs' => $compteurs, 'retards' => $retards]);
}
}
