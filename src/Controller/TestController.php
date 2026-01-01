<?php

namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/test', name: 'test', methods: ['GET'])]
class TestController extends AbstractController
{
    public function __invoke()
    {
        return $this->render('test/index.html.twig');
    }
}
