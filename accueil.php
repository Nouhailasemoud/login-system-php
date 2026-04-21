<?php
session_start();
require_once "database.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id != ?");
$stmt->execute([$user['id']]);
$friends = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Facebook Clone</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial;
}

body{ background:#f0f2f5; }

/* NAVBAR */
.navbar{
    background:#1877f2;
    height:60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 20px;
    color:white;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-left:10px;
    font-weight:bold;
}

/* LAYOUT */
.container{
    display:flex;
    margin-top:20px;
}

.left{
    width:250px;
    background:white;
    margin-left:10px;
    border-radius:10px;
    padding:15px;
    height:85vh;
    overflow:auto;
}

.center{ flex:1; margin:0 15px; }

.right{
    width:250px;
    background:white;
    margin-right:10px;
    border-radius:10px;
    padding:15px;
    height:85vh;
}

/* FRIEND */
.friend{
    padding:10px;
    border-bottom:1px solid #eee;
}

.actions{
    margin-top:10px;
    display:flex;
    gap:5px;
}

.btn-add{
    flex:1;
    padding:6px;
    background:#1877f2;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.btn-suprime{
    flex:1;
    padding:6px;
    background:#e4e6eb;
    border:none;
    border-radius:5px;
}

/* POST */
.post{
    background:white;
    padding:15px;
    margin-bottom:15px;
    border-radius:10px;
}
/* CENTER فقط */
.center{
    flex:1;
    max-width:650px;
    margin:0 auto;
}

/* POST */
.post{
    background:white;
    padding:15px;
    margin-bottom:15px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

/* IMAGES داخل POSTS */
.post img{
    width:100%;
    max-height:350px;
    object-fit:cover;
    border-radius:10px;
    margin-top:10px;
}

/* TEXT تحسين */
.post strong{
    font-size:16px;
    color:#050505;
}

.post p{
    margin-top:5px;
    font-size:14px;
    color:#333;
}
@media (max-width: 900px){

    .container{
        flex-direction:column;
        align-items:center;
    }

    .left, .right{
        width:100%;
        height:auto;
    }

    .center{
        width:100%;
        max-width:100%;
    }
}


@media (max-width: 600px){

    .navbar{
        flex-direction:column;
        height:auto;
        text-align:center;
        gap:5px;
        padding:10px;
    }

    .container{
        padding:5px;
        gap:10px;
    }

    .post{
        padding:12px;
    }

    .post img{
        max-height:220px;
    }

    .left, .right{
        padding:10px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div>
        <a href="#">Accueil</a>
        <a href="#">Aide</a>
    </div>

    <div>
     
        <a href="logout.php" style="color:white;">Déconnexion</a>
    </div>
</div>

<div class="container">

    <!-- LEFT -->
    <div class="left">
        <h3>👤 Profil</h3>
        <p><strong><?php echo $user['prenom']." ".$user['nom']; ?></strong></p>

        <hr>

        <h3>👥 Suggestions</h3>

        <?php foreach($friends as $f){ ?>
        <div class="friend">

            <img src="profile.jpg" style="width:50px;height:50px;border-radius:50%;">

            <strong><?php echo $f['prenom']." ".$f['nom']; ?></strong><br>

            <div class="actions" id="actions-<?php echo $f['id']; ?>">

                <button class="btn-add" onclick="addFriend(<?php echo $f['id']; ?>)">
                    Ajouter
                </button>

                <button class="btn-suprime">
                    Suprimer
                </button>

            </div>

        </div>
        <?php } ?>
    </div>

    <!-- CENTER -->
  <div class="center">

    <div class="post">
        <strong>Bienvenue <?php echo $user['prenom']." ".$user['nom']; ?></strong>
        <p>Bienvenue dans ton réseau social 💙</p>
        <img src="welcome.jpg">
    </div>

    <div class="post">
        <strong>Gitex</strong>
        <p>Stay focused and keep improving, results will come</p>
        <img src="page11.jpg">
    </div>

    <div class="post">
        <strong>Iliyass Haydar </strong>
        <p>The best moments in life are those spent with real friends</p>
        <img src="page12.jpg">
    </div>

</div>

    <!-- RIGHT -->
    <div class="right">
        <h3>💬 Messages</h3>

        <div id="messagesBox"></div>
    </div>

</div>

<!-- JS -->
<script>
function addFriend(id){

    // change buttons
    let actions = document.getElementById("actions-" + id);

    actions.innerHTML = `
        <span style="font-weight:bold;color:#1877f2;">👥 Amis</span>
        <button style="margin-left:10px;padding:6px 10px;background:#42b72a;color:white;border:none;border-radius:5px;">
            Discuter
        </button>
    `;

    // message
    let box = document.getElementById("messagesBox");

    let msg = document.createElement("div");
    msg.style.background = "#e4e6eb";
    msg.style.padding = "10px";
    msg.style.marginTop = "10px";
    msg.style.borderRadius = "8px";

    msg.innerHTML =  "<?php echo $user['prenom']; ?>" + " a ajouté un ami !";

    box.appendChild(msg);
}
</script>

</body>
</html>