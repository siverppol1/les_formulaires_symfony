<?php

namespace App\Controller;

use App\Form\Type\ProductType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/product', name: 'app_product')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(ProductType::class); 
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $data=$form->getData();
            dump($data);
            $this->addFlash('success', 'Produit ajouté au panier !');
        }
        return $this->render('product/index.html.twig', [
            'form' => $form,
        ]);
    }
}
