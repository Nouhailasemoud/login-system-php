<?php
session_start();

if(!isset($_SESSION['temp_user'])){
    header("Location: register.php");
    exit();
}


$user = $_SESSION['temp_user'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Confirmation</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{
    margin:0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f0f2f5;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background-image: linear-gradient(rgba(240,242,245,0.8), rgba(240,242,245,0.8)), url(img_confirm.png);
    background-size: cover;
    background-position: center;
}
.error{
    background:#ffebe8;
    color:#d93025;
    padding:10px;
    border-radius:6px;
    margin-bottom:10px;
    font-size:14px;
    animation: shake 0.3s;
}
/* Card */
.container{
    width:400px;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    text-align:center;
    animation: fadeIn 0.5s ease-in-out;
}

/* Title */
h2{
    color:#1877f2;
    margin-bottom:10px;
}

/* Welcome text */
p{
    color:#333;
    font-size:15px;
}

/* Input */
input{
    width:90%;
    padding:12px;
    margin-top:15px;
    border:1px solid #ddd;
    border-radius:6px;
    font-size:15px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#1877f2;
    box-shadow:0 0 5px rgba(24,119,242,0.3);
}

/* Button */
button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#1877f2;
    border:none;
    color:white;
    font-size:16px;
    font-weight:bold;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#166fe5;
    transform: scale(1.02);
}

/* Small text */
.small{
    font-size:12px;
    color:gray;
    margin-top:10px;
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}
@media (max-width: 600px) {
    .container{
        width: 90%;
        padding: 20px;
    }

    input{
        width: 100%;
    }
}
</style>

</head>
<body>

<div class="container">

    <h2>Confirme ton compte</h2>

    <p>Bienvenue <b><?= $user['prenom'] ?></b></p>

    <p class="small">Pour terminer la création du compte, entre ton mot de passe</p>

    <form method="POST" action="verify.php">
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Confirmer</button>
    </form>

</div>

</body>
</html>