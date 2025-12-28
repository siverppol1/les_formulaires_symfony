<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\Type\SubscribeType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SubscribeController extends AbstractController
{
    #[Route(path: '/subscribe', name: 'app_subscribe_form', methods: ['GET'])]
    public function showForm(): Response
    {
        $form = $this->createForm(SubscribeType::class);

        return $this->render('subscribe/index.html.twig', [
            'form' => $form
        ]);
    }

    #[Route(path: '/subscribe', name: 'app_subscribe', methods: ['POST'])]
    public function proceed(Request $request): Response
    {
        $form = $this->createForm(SubscribeType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $email = $data['email'];

            $this->addFlash('success', "tu es inscris avec l'email : $email");

            return $this->redirectToRoute('app_page');
        }

        return $this->render('subscribe/index.html.twig', [
            'form' => $form
        ]);
    }
}
