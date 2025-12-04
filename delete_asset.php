<?php
// delete_asset.php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success'=>false,'error'=>'Not authenticated']); exit;
}
include 'config.php';
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data || empty($data['id'])) { echo json_encode(['success'=>false,'error'=>'Invalid request']); exit; }
$id = intval($data['id']);
$user_id = $_SESSION['user_id'];

// ensure ownership
$stmt = $conn->prepare("DELETE FROM portfolio WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $user_id);
if ($stmt->execute()) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'error'=>$conn->error]);
}
$stmt->close();