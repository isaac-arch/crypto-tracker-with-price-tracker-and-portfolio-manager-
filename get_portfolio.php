<?php
// get_portfolio.php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success'=>false,'error'=>'Not authenticated']); exit;
}
include 'config.php';

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, coin_id, coin_symbol, amount, buy_price_usd FROM portfolio WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode(['success'=>true,'data'=>$data]);
$stmt->close();