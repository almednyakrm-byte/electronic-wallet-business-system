<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class TestPayments extends TestCase
{
    private $paymentsController;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->paymentsController = new PaymentsController($this->pdo);
    }

    public function testGetPayments()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'amount' => 10.99],
                ['id' => 2, 'amount' => 5.99],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM payments')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $result = $this->paymentsController->getPayments($request, $response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'amount' => 10.99],
            ['id' => 2, 'amount' => 5.99],
        ], json_decode($result->getBody()->getContents(), true));
    }

    public function testGetPaymentById()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'amount' => 10.99]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM payments WHERE id = ?')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->paymentsController->getPaymentById($request, $response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['id' => 1, 'amount' => 10.99], json_decode($result->getBody()->getContents(), true));
    }

    public function testCreatePayment()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([10.99]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO payments (amount) VALUES (?)')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['amount' => 10.99]);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->paymentsController->createPayment($request, $response);

        $this->assertEquals(201, $result->getStatusCode());
        $this->assertEquals(['message' => 'Payment created successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testUpdatePayment()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([10.99, 1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE payments SET amount = ? WHERE id = ?')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['amount' => 10.99]);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->paymentsController->updatePayment($request, $response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'Payment updated successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testDeletePayment()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM payments WHERE id = ?')
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->paymentsController->deletePayment($request, $response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'Payment deleted successfully'], json_decode($result->getBody()->getContents(), true));
    }
}