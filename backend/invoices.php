<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input parameters
    $invoice_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    // SQL query structure: Select all invoices or a specific invoice by id
    $sql = 'SELECT * FROM invoices';
    $params = [];

    if ($invoice_id !== null) {
        $sql .= ' WHERE id = :id';
        $params[':id'] = $invoice_id;
    }

    // Prepare and execute the query using PDO
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // Output processing: Fetch and return the invoices
    $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($invoices);
}

// Handle POST requests
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read input data from the request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    $customer_name = filter_var($data['customer_name'] ?? null, FILTER_SANITIZE_STRING);
    $invoice_date = filter_var($data['invoice_date'] ?? null, FILTER_SANITIZE_STRING);
    $total_amount = filter_var($data['total_amount'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($customer_name === null || $invoice_date === null || $total_amount === null) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // SQL query structure: Insert a new invoice
    $sql = 'INSERT INTO invoices (customer_name, invoice_date, total_amount) VALUES (:customer_name, :invoice_date, :total_amount)';
    $params = [
        ':customer_name' => $customer_name,
        ':invoice_date' => $invoice_date,
        ':total_amount' => $total_amount,
    ];

    // Prepare and execute the query using PDO
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // Output processing: Return the newly created invoice id
    $invoice_id = $pdo->lastInsertId();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $invoice_id]);
}

// Handle PUT requests
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden access']);
        exit;
    }

    // Read input data from the request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    $invoice_id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $customer_name = filter_var($data['customer_name'] ?? null, FILTER_SANITIZE_STRING);
    $invoice_date = filter_var($data['invoice_date'] ?? null, FILTER_SANITIZE_STRING);
    $total_amount = filter_var($data['total_amount'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($invoice_id === null || $customer_name === null || $invoice_date === null || $total_amount === null) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // SQL query structure: Update an existing invoice
    $sql = 'UPDATE invoices SET customer_name = :customer_name, invoice_date = :invoice_date, total_amount = :total_amount WHERE id = :id';
    $params = [
        ':id' => $invoice_id,
        ':customer_name' => $customer_name,
        ':invoice_date' => $invoice_date,
        ':total_amount' => $total_amount,
    ];

    // Prepare and execute the query using PDO
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // Output processing: Return the updated invoice id
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['id' => $invoice_id]);
}

// Handle DELETE requests
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden access']);
        exit;
    }

    // Read input data from the request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    $invoice_id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

    if ($invoice_id === null) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // SQL query structure: Delete an existing invoice
    $sql = 'DELETE FROM invoices WHERE id = :id';
    $params = [
        ':id' => $invoice_id,
    ];

    // Prepare and execute the query using PDO
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // Output processing: Return a success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Invoice deleted successfully']);
}

// Handle invalid request methods
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method not allowed']);
}