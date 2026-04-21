<?php
session_start();
require_once 'database.php';

if(!isset($_SESSION['temp_user'])){
    die("Session expirée");
}

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $input_password = $_POST['password'];
    $user = $_SESSION['temp_user'];

    if(password_verify($input_password, $user['password'])) {

        $sql = "INSERT INTO users (nom, prenom, contact, password, jour, mois, annee, genre)
                VALUES (:nom, :prenom, :contact, :password, :jour, :mois, :annee, :genre)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nom' => $user['nom'],
            ':prenom' => $user['prenom'],
            ':contact' => $user['contact'],
            ':password' => $user['password'],
            ':jour' => $user['jour'],
            ':mois' => $user['mois'],
            ':annee' => $user['annee'],
            ':genre' => $user['genre']
        ]);

        unset($_SESSION['temp_user']);

        header("Location: succes.php");
        exit();

    } else {

        header("Location: confirm.php");
        exit();
    }
}
?>