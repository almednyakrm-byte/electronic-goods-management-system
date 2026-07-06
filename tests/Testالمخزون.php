<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\StockController;
use App\Repository\StockRepository;
use App\Entity\Stock;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testالمخزون extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->getMockBuilder(StockRepository::class)
            ->disableOriginalConstructor()
            ->getMock();

        $this->entityManager = $this->getMockBuilder(EntityManagerInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $this->router = $this->getMockBuilder(RouterInterface::class)
            ->disableOriginalConstructor()
            ->getMock();

        $this->controller = new StockController($this->repository, $this->entityManager, $this->router);
    }

    public function testGetAllStocks()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Stock()]);

        $request = new Request();
        $request->attributes->set('page', 1);

        $response = $this->controller->getAllStocks($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateStock()
    {
        $stock = new Stock();
        $stock->setName('Test Stock');
        $stock->setQuantity(10);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($stock);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = new Request();
        $request->request->set('name', 'Test Stock');
        $request->request->set('quantity', 10);

        $response = $this->controller->createStock($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateStock()
    {
        $stock = new Stock();
        $stock->setId(1);
        $stock->setName('Test Stock');
        $stock->setQuantity(10);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($stock);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($stock);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = new Request();
        $request->attributes->set('id', 1);
        $request->request->set('name', 'Updated Test Stock');
        $request->request->set('quantity', 20);

        $response = $this->controller->updateStock($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteStock()
    {
        $stock = new Stock();
        $stock->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($stock);

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($stock);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = new Request();
        $request->attributes->set('id', 1);

        $response = $this->controller->deleteStock($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This test file assumes that the `StockController` class has methods `getAllStocks`, `createStock`, `updateStock`, and `deleteStock` which handle the CRUD operations. Also, it assumes that the `StockRepository` class has methods `findAll` and `find` which are used to retrieve data from the database. The `EntityManagerInterface` is used to interact with the database. The `RouterInterface` is used to generate URLs.