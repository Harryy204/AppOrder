<?php
header('Content-Type: application/json');
require 'db_connect.php';

$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
$row = $stmt->fetch();
echo json_encode(['orderCount' => $row['count']]);
?>