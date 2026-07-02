<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestInvoices extends TestCase
{
    private $pdo;
    private $invoiceService;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->invoiceService = new InvoiceService($this->pdo);
    }

    public function testGetInvoices()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'customer_name' => 'John Doe', 'total' => 100.00],
                ['id' => 2, 'customer_name' => 'Jane Doe', 'total' => 200.00],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM invoices')
            ->willReturn($stmt);

        $response = $this->invoiceService->getInvoices();
        $this->assertIsArray($response);
        $this->assertCount(2, $response);
    }

    public function testGetInvoiceById()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);
        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'customer_name' => 'John Doe', 'total' => 100.00]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM invoices WHERE id = ?')
            ->willReturn($stmt);

        $response = $this->invoiceService->getInvoiceById(1);
        $this->assertIsArray($response);
        $this->assertEquals(1, $response['id']);
    }

    public function testCreateInvoice()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['John Doe', 100.00]);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO invoices (customer_name, total) VALUES (?, ?)')
            ->willReturn($stmt);

        $response = $this->invoiceService->createInvoice(['customer_name' => 'John Doe', 'total' => 100.00]);
        $this->assertTrue($response);
    }

    public function testUpdateInvoice()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1, 'John Doe', 100.00]);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE invoices SET customer_name = ?, total = ? WHERE id = ?')
            ->willReturn($stmt);

        $response = $this->invoiceService->updateInvoice(1, ['customer_name' => 'John Doe', 'total' => 100.00]);
        $this->assertTrue($response);
    }

    public function testDeleteInvoice()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM invoices WHERE id = ?')
            ->willReturn($stmt);

        $response = $this->invoiceService->deleteInvoice(1);
        $this->assertTrue($response);
    }
}

class InvoiceService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getInvoices()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM invoices');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getInvoiceById($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM invoices WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createInvoice($data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO invoices (customer_name, total) VALUES (?, ?)');
        $stmt->execute([$data['customer_name'], $data['total']]);
        return $stmt->rowCount() > 0;
    }

    public function updateInvoice($id, $data)
    {
        $stmt = $this->pdo->prepare('UPDATE invoices SET customer_name = ?, total = ? WHERE id = ?');
        $stmt->execute([$data['customer_name'], $data['total'], $id]);
        return $stmt->rowCount() > 0;
    }

    public function deleteInvoice($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM invoices WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}