<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Client;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\DBAL\DriverManager;

class Testالعمليات_المصرفية extends TestCase
{
    private $client;
    private $router;
    private $pdo;

    protected function setUp(): void
    {
        $this->client = new Client();
        $this->router = $this->createMock(RouterInterface::class);
        $this->pdo = DriverManager::getConnection([
            'dbname' => 'test',
            'user' => 'root',
            'password' => '',
            'host' => 'localhost',
            'driver' => 'pdo_mysql',
        ]);
    }

    public function testGetOperations()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM operations')
            ->willReturn($this->createMock(\Doctrine\DBAL\Statement::class));

        $this->client->request('GET', '/operations');
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostOperation()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO operations (name, description) VALUES (?, ?)')
            ->willReturn($this->createMock(\Doctrine\DBAL\Statement::class));

        $request = new Request([], [], [], [], [], json_encode(['name' => 'Operation 1', 'description' => 'Description 1']));
        $this->client->request('POST', '/operations', $request);
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutOperation()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE operations SET name = ?, description = ? WHERE id = ?')
            ->willReturn($this->createMock(\Doctrine\DBAL\Statement::class));

        $request = new Request([], [], [], [], [], json_encode(['name' => 'Operation 1', 'description' => 'Description 1']));
        $this->client->request('PUT', '/operations/1', $request);
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteOperation()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM operations WHERE id = ?')
            ->willReturn($this->createMock(\Doctrine\DBAL\Statement::class));

        $this->client->request('DELETE', '/operations/1');
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This code assumes that the `operations` table exists in the database and has an `id` column. The `createMock` method is used to create mock objects for the `Doctrine\DBAL\Statement` class. The `expects` method is used to specify the expected behavior of the mock objects. The `once` method is used to specify that the method should be called only once. The `with` method is used to specify the arguments that should be passed to the method. The `willReturn` method is used to specify the return value of the method.