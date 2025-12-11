<?php
require_once __DIR__.'/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $stmt = $pdo->prepare('INSERT INTO contacts (name,email,message,created_at) VALUES (?,?,?,NOW())');
    $stmt->execute([$name,$email,$message]);
}
header('Location: ' . (defined('BASE_URL')? BASE_URL : '/edgrow') . '/contact.php');
exit;
