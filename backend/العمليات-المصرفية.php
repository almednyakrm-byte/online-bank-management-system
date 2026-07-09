<?php

// Import database connection file
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data from JSON or POST request
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

// Define table name and columns
$tableName = 'العمليات_المصرفية';
$columns = array('id', 'description', 'amount', 'date', 'user_id');

// Define validation rules
$validationRules = array(
    'description' => 'required',
    'amount' => 'required|numeric',
    'date' => 'required|date',
    'user_id' => 'required|numeric'
);

// Validate input data
foreach ($validationRules as $field => $rules) {
    $value = $input[$field];
    if (empty($value)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Validation failed: ' . $field . ' is required'));
        exit;
    }
    if (strpos($rules, 'numeric') !== false) {
        if (!is_numeric($value)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(array('error' => 'Validation failed: ' . $field . ' must be a number'));
            exit;
        }
    }
    if (strpos($rules, 'date') !== false) {
        if (!DateTime::createFromFormat('Y-m-d', $value)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(array('error' => 'Validation failed: ' . $field . ' must be a valid date'));
            exit;
        }
    }
}

// Sanitize input data
foreach ($columns as $column) {
    $input[$column] = filter_var($input[$column], FILTER_SANITIZE_STRING);
}

// Handle CRUD operations
if (isset($input['id'])) {
    // Update operation
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden: only admin can edit'));
        exit;
    }
    $id = $input['id'];
    $query = "UPDATE $tableName SET description = :description, amount = :amount, date = :date, user_id = :user_id WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':description', $input['description']);
    $stmt->bindParam(':amount', $input['amount']);
    $stmt->bindParam(':date', $input['date']);
    $stmt->bindParam(':user_id', $input['user_id']);
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record updated successfully'));
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Failed to update record'));
    }
} elseif (isset($input['description'])) {
    // Create operation
    $query = "INSERT INTO $tableName (description, amount, date, user_id) VALUES (:description, :amount, :date, :user_id)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':description', $input['description']);
    $stmt->bindParam(':amount', $input['amount']);
    $stmt->bindParam(':date', $input['date']);
    $stmt->bindParam(':user_id', $input['user_id']);
    if ($stmt->execute()) {
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record created successfully'));
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Failed to create record'));
    }
} else {
    // Read operation
    if (isset($input['id'])) {
        $id = $input['id'];
        $query = "SELECT * FROM $tableName WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $record = $stmt->fetch();
        if ($record) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($record);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(array('error' => 'Record not found'));
        }
    } else {
        $query = "SELECT * FROM $tableName";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $records = $stmt->fetchAll();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($records);
    }
} elseif (isset($input['delete'])) {
    // Delete operation
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden: only admin can delete'));
        exit;
    }
    $id = $input['delete'];
    $query = "DELETE FROM $tableName WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record deleted successfully'));
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Failed to delete record'));
    }
} else {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Invalid request'));
}