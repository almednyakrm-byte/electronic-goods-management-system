<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProductsController;
use App\Repository\ProductsRepository;
use App\Service\ProductsService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالمنتجات extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(ProductsRepository::class);
        $this->service = $this->createMock(ProductsService::class);
        $this->controller = new ProductsController($this->repository, $this->service);
    }

    public function testGetProducts()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM products')
            ->willReturn($this->createMock('PDOStatement'));

        $request = new Request();
        $response = $this->controller->getProducts($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetProductById()
    {
        $productId = 1;
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM products WHERE id = ?', [$productId])
            ->willReturn($this->createMock('PDOStatement'));

        $request = new Request();
        $response = $this->controller->getProduct($request, ['id' => $productId]);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetProductByIdNotFound()
    {
        $productId = 1;
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM products WHERE id = ?', [$productId])
            ->willReturn($this->createMock('PDOStatement'));

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->controller->getProduct($request, ['id' => $productId]);
    }

    public function testCreateProduct()
    {
        $productData = ['name' => 'Product 1', 'price' => 10.99];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO products (name, price) VALUES (?, ?)')
            ->willReturn($this->createMock('PDOStatement'));

        $request = new Request([], [], ['product' => $productData]);
        $response = $this->controller->createProduct($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateProduct()
    {
        $productId = 1;
        $productData = ['name' => 'Product 1', 'price' => 10.99];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE products SET name = ?, price = ? WHERE id = ?', [$productData['name'], $productData['price'], $productId])
            ->willReturn($this->createMock('PDOStatement'));

        $request = new Request([], [], ['product' => $productData]);
        $response = $this->controller->updateProduct($request, ['id' => $productId]);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteProduct()
    {
        $productId = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM products WHERE id = ?', [$productId])
            ->willReturn($this->createMock('PDOStatement'));

        $request = new Request();
        $response = $this->controller->deleteProduct($request, ['id' => $productId]);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1.  **Get Products**: Tests the `getProducts` method to ensure it returns a successful response when retrieving all products.
2.  **Get Product by ID**: Tests the `getProduct` method to ensure it returns a successful response when retrieving a product by its ID.
3.  **Get Product by ID (Not Found)**: Tests the `getProduct` method to ensure it throws a `NotFoundHttpException` when trying to retrieve a product that does not exist.
4.  **Create Product**: Tests the `createProduct` method to ensure it creates a new product and returns a successful response.
5.  **Update Product**: Tests the `updateProduct` method to ensure it updates an existing product and returns a successful response.
6.  **Delete Product**: Tests the `deleteProduct` method to ensure it deletes a product and returns a successful response.

Note that this test file uses mocking to isolate the dependencies of the `ProductsController` class, allowing for more focused and efficient testing.