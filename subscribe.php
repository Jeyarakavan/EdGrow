<?php
require_once __DIR__.'/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $stmt = $pdo->prepare('INSERT INTO subscribers (email,created_at) VALUES (?,NOW())');
    $stmt->execute([$email]);
}
header('Location: ' . (defined('BASE_URL')? BASE_URL : '/edgrow') . '/index.php');
exit;
