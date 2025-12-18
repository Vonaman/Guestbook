<?php

namespace App\Controller;

use App\Repository\CommentRepository;
use App\Repository\ConferenceRepository;
use App\Entity\Conference;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ConferenceController extends AbstractController
{
    #[Route('/conference', name: 'app_conference')]
    public function index(ConferenceRepository $conferenceRepo): Response
    {
        
        $conferences = $conferenceRepo->findAll();

        return $this->render('conference/index.html.twig', [
            'controller_name' => 'ConferenceController',
            'conferences' => $conferences,
        ]);
    }

    #[Route('/conference/{id}', name: 'ficheConference')]
    public function show(string $id, ConferenceRepository $conferenceRepository, CommentRepository $commentRepo, Request $request): Response {



        $conference = $conferenceRepository->find($id);
        $offset = max(0, $request->get('offset', 0));

        $comments = $commentRepo->getCommentPaginator($conference, $offset);

        return $this->render('conference/show.html.twig', [
            'conference' => $conference,
            'comments' => $comments,
            'previous' => $offset - 2,
            'next' => min(count($comments), $offset + 2),
        ]);
    }
}
