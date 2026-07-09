<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\التحويلاتController;
use App\Repository\التحويلاتRepository;
use App\Entity\التحويلات;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالتحويلات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(التحويلاتRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->entityManager->method('getRepository')->willReturn($this->repository);

        $this->controller = new التحويلاتController($this->entityManager);
    }

    public function testGetAll()
    {
        $expectedResponse = ['data' => []];
        $this->repository->method('findAll')->willReturn([]);

        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testGetById()
    {
        $id = 1;
        $expectedResponse = ['data' => []];
        $this->repository->method('find')->with($id)->willReturn(new التحويلات());

        $response = $this->controller->getById($id);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testGetByIdNotFound()
    {
        $id = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->repository->method('find')->with($id)->willReturn(null);

        $this->controller->getById($id);
    }

    public function testCreate()
    {
        $data = ['name' => 'test'];
        $expectedResponse = ['data' => []];
        $this->repository->method('save')->with($data)->willReturn(new التحويلات());

        $request = new Request();
        $request->request->replace($data);
        $response = $this->controller->create($request);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'test'];
        $expectedResponse = ['data' => []];
        $this->repository->method('find')->with($id)->willReturn(new التحويلات());
        $this->repository->method('save')->with($data)->willReturn(new التحويلات());

        $request = new Request();
        $request->request->replace($data);
        $response = $this->controller->update($id, $request);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testUpdateNotFound()
    {
        $id = 1;
        $data = ['name' => 'test'];
        $this->expectException(NotFoundHttpException::class);
        $this->repository->method('find')->with($id)->willReturn(null);

        $request = new Request();
        $request->request->replace($data);
        $this->controller->update($id, $request);
    }

    public function testDelete()
    {
        $id = 1;
        $expectedResponse = ['data' => []];
        $this->repository->method('find')->with($id)->willReturn(new التحويلات());
        $this->repository->method('remove')->with(new التحويلات())->willReturn(null);

        $response = $this->controller->delete($id);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testDeleteNotFound()
    {
        $id = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->repository->method('find')->with($id)->willReturn(null);

        $this->controller->delete($id);
    }
}