<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../auth.php';
require_admin();
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM pecas WHERE id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
header('Location: products.php');
