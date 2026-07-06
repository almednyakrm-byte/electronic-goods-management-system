<?php

namespace App\Tests\Controller;

use App\Controller\OrdersController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testالطلبات extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new OrdersController($this->pdoMock);
    }

    public function testGetOrders()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM orders')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getOrders();
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreateOrder()
    {
        $request = new Request();
        $request->request->set('customer_name', 'John Doe');
        $request->request->set('order_date', '2022-01-01');
        $request->request->set('total', 100.00);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO orders (customer_name, order_date, total) VALUES (:customer_name, :order_date, :total)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->createOrder($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateOrder()
    {
        $request = new Request();
        $request->request->set('id', 1);
        $request->request->set('customer_name', 'Jane Doe');
        $request->request->set('order_date', '2022-01-02');
        $request->request->set('total', 200.00);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE orders SET customer_name = :customer_name, order_date = :order_date, total = :total WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->updateOrder($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteOrder()
    {
        $request = new Request();
        $request->request->set('id', 1);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM orders WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->deleteOrder($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }
}


This test file uses PHPUnit to test the CRUD API operations on the 'الطلبات' module. It creates a mock PDO object to simulate database interactions and tests the GET, POST, PUT, and DELETE requests. Each test method verifies that the correct response is returned from the controller method.