<?php
session_start();
require_once 'database.php';

$message = "";

if(isset($_POST['connecter'])){

    $contact = $_POST['contact'];
    $password = $_POST['password'];

    if(empty($contact) || empty($password)){
        $message = "Tous les champs sont obligatoires";
    } else {

        $sql = "SELECT * FROM users WHERE contact = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$contact]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){

            $_SESSION['user'] = $user;

            header("Location: accueil.php");
            exit();

        } else {
            $message = "Mot de passe ou contact incorrect !";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
  font-family: "Segoe UI", Arial, sans-serif;
    background-image: url(page10.jpg);
    background-size: cover;
    background-position: center;

    height: 100vh;
    margin: 0;

    display: flex;
    justify-content: flex-end; 
    align-items: center;

    padding-right: 100px;
}

.login {
   background: white;
    text-align:center;
    width:360px;
    padding:25px;
    border-radius:12px;
    box-shadow: 0 2px 10px rgba(24, 119, 242, 0.15);

}

input {
    width:90%;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

.btn-blue {
    width:95%;
    padding:10px;
    background: linear-gradient(135deg,  #3686ed,  #1877F2);
   
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.btn-blue:hover{
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(29,78,216,0.3);
}

.btn-green {
    width:95%;
    padding:10px;
    background: linear-gradient(135deg, #3686ed,  #1877F2);
   
    color:white;
    border:none;
    border-radius:6px;
    display:block;
    margin-top:10px;
    text-decoration:none;
}
.btn-green:hover{
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(29,78,216,0.3);
}
.error{
    color:red;
    margin-bottom:10px;
}
.right-side {
    color: #1877F2;
    font-size: 36px;
    font-weight: 800;
    line-height: 1.3;
}
.container{
    display: flex;
    flex-direction: column;
    gap: 20px;
    max-width: 420px;
}
@media (max-width: 768px) {
    body{
        justify-content: center;
        padding-right: 0;
    }

    .container{
        width: 90%;
        margin: auto;
    }

    .right-side{
        font-size: 22px;
        text-align: center;
    }

    .login{
        width: 100%;
    }
}
</style>
</head>

<body>
<div class="container">
        <div class="right-side">
    Connecte-toi et reste en contact avec tes amis
</div>
<div class="login">


    <h2>Se connecter</h2>


    <?php if($message): ?>
        <div class="error"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="contact" placeholder="Email ou mobile" required>

        <input type="password" name="password" placeholder="Mot de passe" required>

     
        <button type="submit" name="connecter" class="btn-blue">
            Se connecter
        </button>
     
     <p style="color:red;">
    <?= $message ?>
        </p>
    </form>

    <div style="margin:10px 0;">ou</div>


    <a href="index.php" class="btn-green">
        Créer un compte
    </a>

</div>

</div>

</body>
</html>