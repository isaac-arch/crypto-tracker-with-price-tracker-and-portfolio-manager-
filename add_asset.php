<?php
// add_asset.php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success'=>false,'error'=>'Not authenticated']); exit;
}
include 'config.php';
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) { echo json_encode(['success'=>false,'error'=>'Invalid request']); exit; }

$coin_id = trim($data['coin_id'] ?? '');
$coin_symbol = trim($data['coin_symbol'] ?? '');
$amount = $data['amount'] ?? 0;
$buy_price = $data['buy_price'] ?? null;

if ($coin_id === '' || $coin_symbol === '' || $amount == 0) {
    echo json_encode(['success'=>false,'error'=>'Missing fields']); exit;
}

$user_id = $_SESSION['user_id'];

// insert
$stmt = $conn->prepare("INSERT INTO portfolio (user_id, coin_id, coin_symbol, amount, buy_price_usd) VALUES (?,?,?,?,?)");
$stmt->bind_param('issdd', $user_id, $coin_id, $coin_symbol, $amount, $buy_price);
if ($stmt->execute()) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'error'=>$conn->error]);
}
$stmt->close();