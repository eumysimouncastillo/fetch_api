<?php
header('Content-Type: application/json');

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['snack'], $input['quantity'], $input['cash'], $input['price'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$snack = $input['snack'];
$quantity = $input['quantity'];
$cash = $input['cash'];
$price = $input['price'];

// Check for empty or invalid values
if ($quantity <= 0 || $cash < 0) {
    echo json_encode(['success' => false, 'message' => 'Quantity and cash must be valid numbers']);
    exit;
}

// Calculate total price
$total = $quantity * $price;

// Check if cash is enough
if ($cash < $total) {
    echo json_encode(['success' => false, 'message' => 'Insufficient cash']);
    exit;
}

// Successful transaction, calculate change
$change = $cash - $total;
echo json_encode(['success' => true, 'change' => $change]);
