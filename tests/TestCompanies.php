<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestCompanies extends TestCase
{
    private $pdo;
    private $companiesController;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->companiesController = new CompaniesController($this->pdo);
    }

    public function testGetCompanies()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Company 1'],
                ['id' => 2, 'name' => 'Company 2'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM companies')
            ->willReturn($stmt);

        $response = $this->companiesController->getCompanies();

        $this->assertIsArray($response);
        $this->assertCount(2, $response);
    }

    public function testGetCompany()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'Company 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM companies WHERE id = ?')
            ->willReturn($stmt);

        $response = $this->companiesController->getCompany(1);

        $this->assertIsArray($response);
        $this->assertEquals(1, $response['id']);
    }

    public function testCreateCompany()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['Company 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO companies (name) VALUES (?)')
            ->willReturn($stmt);

        $response = $this->companiesController->createCompany(['name' => 'Company 1']);

        $this->assertTrue($response);
    }

    public function testUpdateCompany()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['Company 1', 1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE companies SET name = ? WHERE id = ?')
            ->willReturn($stmt);

        $response = $this->companiesController->updateCompany(1, ['name' => 'Company 1']);

        $this->assertTrue($response);
    }

    public function testDeleteCompany()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM companies WHERE id = ?')
            ->willReturn($stmt);

        $response = $this->companiesController->deleteCompany(1);

        $this->assertTrue($response);
    }
}

class CompaniesController
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getCompanies()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM companies');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCompany($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM companies WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createCompany($data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO companies (name) VALUES (?)');
        return $stmt->execute([$data['name']]);
    }

    public function updateCompany($id, $data)
    {
        $stmt = $this->pdo->prepare('UPDATE companies SET name = ? WHERE id = ?');
        return $stmt->execute([$data['name'], $id]);
    }

    public function deleteCompany($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM companies WHERE id = ?');
        return $stmt->execute([$id]);
    }
}