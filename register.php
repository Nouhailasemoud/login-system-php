<?php
session_start();
require_once "database.php";

$email_error = "";
$password_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = htmlspecialchars(trim($_POST['nom'] ?? ""));
    $prenom = htmlspecialchars(trim($_POST['prenom'] ?? ""));
    $contact = htmlspecialchars(trim($_POST['contact'] ?? ""));
    $password = trim($_POST['password'] ?? "");

    $jour = $_POST['jour'] ?? null;
    $mois = $_POST['mois'] ?? null;
    $annee = $_POST['annee'] ?? null;
    $genre = $_POST['genre'] ?? null;

    /* VALIDATION */
    if (empty($nom) || empty($prenom) || empty($contact) || empty($password)) {
        $email_error = "Tous les champs sont obligatoires";
    }

    if (!filter_var($contact, FILTER_VALIDATE_EMAIL) &&
        !preg_match("/^[0-9]{10,15}$/", $contact)) {
        $email_error = "Email ou téléphone invalide";
    }

    if (strlen($password) < 6) {
        $password_error = "Mot de passe min 6 caractères";
    }

    if (empty($jour) || empty($mois) || empty($annee) || empty($genre)) {
        $email_error = "Complétez toutes les informations";
    }


    if (empty($email_error) && empty($password_error)) {

        $_SESSION['temp_user'] = [
            'nom' => $nom,
            'prenom' => $prenom,
            'contact' => $contact,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'jour' => $jour,
            'mois' => $mois,
            'annee' => $annee,
            'genre' => $genre
        ];

        header("Location: confirm.php");
        exit();
    }
}
?>