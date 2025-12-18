<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use App\Repository\ConferenceRepository;
use App\Entity\Conference;
use App\Form\CommentFormType;
use App\Form\ConferenceFormType;
use Symfony\Bridge\Doctrine\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\Persistence\ManagerRegistry as PersistanceManagerRegistry;
use Symfony\Component\Form\Extension\Core\Type\RadioType;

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

    #[Route('/conference/new-conf', name: 'FormNewConference')]
    public function createConference(Request $request, PersistanceManagerRegistry $doctrine): Response {

        $conference = new Conference();
        $form = $this->createForm(ConferenceFormType::class, $conference)
        ->add('validate', SubmitType::class, [
            'label' => 'Envoyer',
            'attr' => ['class' => 'btn btn-primary mt-3 w-100']
        ])
        ->remove('photoFileName')
        ->add('international', RadioType::class, [
            'label' => 'La conférence est-elle internationale ?'
        ])
        ;

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $conference->setPhotoFileName(null);
            $doctrine->getManager()->persist($conference);
            $doctrine->getManager()->flush();

            return $this->redirectToRoute('app_conference');
        };

        return $this->render('conference/formNewConference.html.twig', [
            "conference" => $conference,
            "form" => $form->createView(),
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

    #[Route('/conference/{id}/newComment', name: 'FormConference')]
    public function createComment(Conference $conference, Request $request, PersistanceManagerRegistry $doctrine): Response {

        $comment = new Comment();
        $form = $this->createForm(CommentFormType::class, $comment)
        ->add('email', EmailType::class, [
            'label' => 'Votre email'
        ])
        ->add('validate', SubmitType::class, [
            'label' => 'Envoyer',
            'attr' => ['class' => 'btn btn-primary mt-3 w-100']
        ])
        ->remove('createdAt')
        ->remove('conference');

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $comment->setConference($conference);
            $comment->setCreatedAt(new \DateTimeImmutable());
            $doctrine->getManager()->persist($comment);
            $doctrine->getManager()->flush();

            return $this->redirectToRoute('ficheConference', ['id' => $conference->getId()]);
        };

        return $this->render('conference/formComment.html.twig', [
            "conference" => $conference,
            "form" => $form->createView(),
        ]); 
    }
}
