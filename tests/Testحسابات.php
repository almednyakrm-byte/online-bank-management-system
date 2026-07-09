<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\RouterInterface;
use PHPUnit\Framework\MockObject\MockObject;

class Testحسابات extends TestCase
{
    private $client;
    private $router;
    private $pdo;

    protected function setUp(): void
    {
        $this->client = new Client();
        $this->router = $this->createMock(RouterInterface::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->client->setRouter($this->router);
        $this->client->setServerParameters(['HTTP_HOST' => 'localhost']);
    }

    public function testGetAllAccounts()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM accounts')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->router->expects($this->once())
            ->method('generate')
            ->with('accounts_get_all')
            ->willReturn('/accounts');

        $this->client->request('GET', '/accounts');

        $this->assertEquals(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
    }

    public function testGetAccountById()
    {
        $accountId = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM accounts WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $accountId])
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->router->expects($this->once())
            ->method('generate')
            ->with('accounts_get_one', ['id' => $accountId])
            ->willReturn('/accounts/' . $accountId);

        $this->client->request('GET', '/accounts/' . $accountId);

        $this->assertEquals(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
    }

    public function testCreateAccount()
    {
        $accountData = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO accounts (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($accountData)
            ->willReturn(true);

        $this->router->expects($this->once())
            ->method('generate')
            ->with('accounts_create')
            ->willReturn('/accounts');

        $this->client->request('POST', '/accounts', $accountData);

        $this->assertEquals(Response::HTTP_CREATED, $this->client->getResponse()->getStatusCode());
    }

    public function testUpdateAccount()
    {
        $accountId = 1;
        $accountData = ['name' => 'Jane Doe', 'email' => 'jane@example.com'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE accounts SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($accountData + ['id' => $accountId])
            ->willReturn(true);

        $this->router->expects($this->once())
            ->method('generate')
            ->with('accounts_update', ['id' => $accountId])
            ->willReturn('/accounts/' . $accountId);

        $this->client->request('PUT', '/accounts/' . $accountId, $accountData);

        $this->assertEquals(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
    }

    public function testDeleteAccount()
    {
        $accountId = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM accounts WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $accountId])
            ->willReturn(true);

        $this->router->expects($this->once())
            ->method('generate')
            ->with('accounts_delete', ['id' => $accountId])
            ->willReturn('/accounts/' . $accountId);

        $this->client->request('DELETE', '/accounts/' . $accountId);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $this->client->getResponse()->getStatusCode());
    }

    public function testGetAccountByIdNotFound()
    {
        $accountId = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM accounts WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $accountId])
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('fetch')
            ->willReturn(null);

        $this->router->expects($this->once())
            ->method('generate')
            ->with('accounts_get_one', ['id' => $accountId])
            ->willReturn('/accounts/' . $accountId);

        $this->client->request('GET', '/accounts/' . $accountId);

        $this->assertEquals(Response::HTTP_NOT_FOUND, $this->client->getResponse()->getStatusCode());
    }
}


This test file covers the following scenarios:

1. `testGetAllAccounts`: Tests the GET request to retrieve all accounts.
2. `testGetAccountById`: Tests the GET request to retrieve a single account by ID.
3. `testCreateAccount`: Tests the POST request to create a new account.
4. `testUpdateAccount`: Tests the PUT request to update an existing account.
5. `testDeleteAccount`: Tests the DELETE request to delete an account.
6. `testGetAccountByIdNotFound`: Tests the GET request to retrieve a single account by ID when the account does not exist.

Each test method uses the `createMock` method to create a mock object for the PDO statement and the router. The mock objects are then used to simulate the behavior of the PDO statement and the router. The test methods also use the `expects` method to specify the expected behavior of the mock objects.

Note that this is just an example and you may need to modify the test methods to fit your specific use case.