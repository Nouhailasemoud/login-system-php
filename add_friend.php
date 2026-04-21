<?php
session_start();
require_once "database.php";

if(!isset($_SESSION['user'])){
    exit();
}

$user_id = $_SESSION['user']['id'];
$friend_id = $_POST['friend_id'];

$stmt = $pdo->prepare("INSERT INTO friends (user_id, friend_id) VALUES (?, ?)");
$stmt->execute([$user_id, $friend_id]);

echo "ok";
?>