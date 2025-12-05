<?php
require 'includes/db.php';
session_start();


header('Content-Type: application/json');

// 1. Check if user is logged in
if (!isset($_SESSION['user']) || !isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first.']);
    exit;
}

// 2. Get the raw POST data (JSON from JavaScript)
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data || empty($data['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty.']);
    exit;
}

// 3. Calculate Total and Prepare Items String
$cart = $data['cart'];
$total = 0;

// Calculate total based on the data sent
// (Note: For a real live site, you should look up prices in the DB to prevent hacking, 
// but this works for your project requirements)
foreach($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

// Convert cart array to a JSON string so it fits in the text column
$itemsString = json_encode($cart);

// 4. Insert into Database
try {
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, items, total_price) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $itemsString, $total]);
    
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>