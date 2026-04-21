<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Success</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{
    margin:0;
    font-family:Arial;
    background:#f0f2f5;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
     background-image: linear-gradient(rgba(230, 229, 229, 0.5), rgba(222, 222, 222, 0.5)), url(img_confirm.png); 
    background-position: center;  
    background-repeat: no-repeat;  
    background-size: cover;
    background-attachment: fixed;
}


.card{
    background:white;
    padding:40px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 0 10px #ccc;
    width:350px;
}

h1{
    color:#166fe5; 
}

p{
    color:#606770;
}

a{
    display:inline-block;
    margin-top:15px;
    padding:10px 15px;
    background:#1877f2;
    color:white;
    text-decoration:none;
    border-radius:6px;
}
.check-circle{
    width:90px;
    height:90px;
    background:#166fe5;
    color:white;
    font-size:50px;
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:50%;
    margin:20px auto;

    
    animation: pop 0.6s ease-out;
}


@keyframes pop{
    0%{
        transform: scale(0);
        opacity:0;
    }
    70%{
        transform: scale(1.2);
        opacity:1;
    }
    100%{
        transform: scale(1);
    }
}
@media (max-width: 600px) {
    .card{
        width: 90%;
        padding: 20px;
    }

    h1{
        font-size: 20px;
    }

    .check-circle{
        width:60px;
        height:60px;
        font-size:30px;
    }
}
</style>
</head>

<body>

<div class="card">
    <h1><div class="check-circle">
    ✔
</div> Compte créé avec succès</h1>
    <p>Votre compte a été confirmé avec succès.</p>

    <a href="authentification.php">Se connecter</a>
</div>

</body>
</html>