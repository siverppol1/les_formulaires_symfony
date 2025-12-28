<?php
namespace App\Controller;

use App\Course\Handler\DefaultCourseHandler;
use App\Form\Type\AddToWishlistType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/catalog', name: 'app_catalog_')]
class CatalogController extends AbstractController
{
    public function __construct(
        private readonly DefaultCourseHandler $courseHandler
    ) {}
    

    #[Route(path: '/{slug}', name: 'view')]
    public function show(string $slug): Response
    {
        $course = $this->courseHandler->getCourseBySlug($slug) ?? throw $this->createNotFoundException('La page que vous demandez est introvable');

        return $this->render('catalog/show.html.twig', [
            'course' => $course,
            'form' => $this->createForm(AddToWishlistType::class),
        ]);
    }

    #[Route(path: '/all', name: 'all', priority: 1)]
    public function all(): Response
    {
        return $this->render('catalog/index.html.twig',[
           'courses' => $this->courseHandler->fetchAllCourses(),
        ]);
    }

    public function similarCourses(int $limit = 2): Response
    {
        
        $allCourses = $this->courseHandler->fetchAllCourses();
        $firstCourse = reset($allCourses);

        $similarCourses = $this->courseHandler->getSimilarCourses($firstCourse, $limit);

        return $this->render('catalog/similar_courses.html.twig', [
            'courses' => $similarCourses,
        ]);
    }
}

