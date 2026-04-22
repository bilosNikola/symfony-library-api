<?php

namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/books', name: 'api_')]
class BookController extends AbstractController
{
    
    #[Route('/', name: 'books', methods: ["POST"])]
    public function index(BookRepository $bookRepository): JsonResponse
    {
        $books = $bookRepository->findAll();

        return $this->json([
            "message" => "books",
            "data" => $books,
            "status" => JsonResponse::HTTP_OK
        ]);
    }

   
    #[Route('/new', name: 'book_create', methods: ["POST"])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        // $data = json_decode($request->getContent(), true);

        $name = $request->request->get('name');
        $author = $request->request->get('author');
        $price = $request->request->get('price');
       if(!$name || !$author || !$price){
        return $this->json([
            "message" => "missing data",
            "status" => JsonResponse::HTTP_BAD_REQUEST
        ]);
        
       }

        $book = new Book();
        $book->setTitle($name);
        $book->setAuthor($author);
        $book->setPrice($price  );

        $em->persist($book);
        $em->flush();

        return $this->json([
            "message" => "book created",
            "data" => $book,
            "status" => JsonResponse::HTTP_CREATED
        ]);

         return $this->json([
            "message" => "product created",
            "status" => JsonResponse::HTTP_CREATED
         

        ]);
        
    }

       #[Route('/{id}', name: 'book_show', methods: ["GET"])]
    public function show(?Book $book): JsonResponse
    {
      if (null === $book) {
           return $this->json([
        "message" => "book not found",
        "data" => $book,
        "status" => JsonResponse::HTTP_NOT_FOUND    
      ]);
      }
      return $this->json([
        "message" => "book found",
        "data" => $book,
        "status" => JsonResponse::HTTP_OK
      ]);
    }
}