<?php

 // Function pour gérer tous les annes de 2026 a 1905
function getYears($selectedYear = 1970) {
    for ($year = 2026; $year >= 1905; $year--) {
        $selected = ($year == $selectedYear) ? "selected" : "";
        echo "<option value='$year' $selected>$year</option>";
    }
}

// Function pour gérer tous les mois
function getMonths() {
    $months = ["JANVIER", "FÉVRIER", "MARS", "AVRIL", "MAI", "JUIN", "JUILLET", "AOÛT", "SEPTEMBRE", "OCTOBRE", "NOVEMBRE", "DÉCEMBRE"];
    foreach ($months as $index => $m) {
        $val = $index + 1;
        echo "<option value='$val'>$m</option>";
    }
}

// Function pour gérer tous les jours de 1 a 31
function getDays() {
    for ($day = 1; $day <= 31; $day++) {
        echo "<option value='$day'>$day</option>";
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte Facebook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
   

    <style>
     body {
    background-color: #f0f2f5;
    font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
}

.main-container {
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 50px;
    min-height: 100vh;
    max-width: 1200px;
    margin: 0 auto;
}


.hero-content {
    width: 50%;
}

.text-side h1 {
    font-size: 3.2rem;
    font-weight: 800;
    color: #1c1e21;
    margin-bottom: 40px;
}

.text-side span {
    color: #1877f2;
}


.image-grid {
    position: relative;
    height: 350px;
    width: 100%;
}

.image-grid img {
    border-radius: 15px;
    position: absolute;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    object-fit: cover;
}

.img-1 { width: 220px; height: 300px; top: 0; left: 120px; z-index: 1; }
.img-2 { width: 140px; height: 140px; top: 40px; left: 0; z-index: 2; }
.img-3 { width: 160px; height: 180px; bottom: 0; left: 40px; z-index: 3; }

.circle-profile {
    position: absolute;
    bottom: -20px;
    left: 200px;
    width: 90px;
    height: 90px;
    border-radius: 50%;
    border: 5px solid white;
    overflow: hidden;
    z-index: 4;
}

.circle-profile img { width: 100%; height: 100%; position: static; }



.fb-card {
    background: #fff;
    width: 432px;
    padding: 16px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,.1), 0 8px 16px rgba(0,0,0,.1);
    font-family: SFProDisplay-Regular, Helvetica, Arial, sans-serif;
}


.fb-card h2 {
    font-size: 32px;
    line-height: 38px;
    margin-bottom: 15px;
    font-weight: 600;
}


.row-inputs,
.row-selects,
.row-gender {
    display: flex;
    gap: 12px;
    margin-bottom: 12px;
}


input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 11px;
    background: #f5f6f7;
    border: 1px solid #dddfe2;
    border-radius: 5px;
    font-size: 15px;
    box-sizing: border-box;
}

input:focus,
select:focus {
    border-color: #1877f2;
    outline: none;
}

select {
    width: 100%;
    padding: 11px;
    background: #f5f6f7;
    border: 1px solid #dddfe2;
    border-radius: 5px;
    font-size: 15px;
    box-sizing: border-box;
}


.gender-box {
    flex: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #ccd0d5;
    border-radius: 5px;
    padding: 10px;
    cursor: pointer;
}


button[type="submit"] {
    display: block;
    width: 194px;
    margin: 20px auto;
    background: #1877f2;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 18px;
    font-weight: bold;
    padding: 10px 20px;
    cursor: pointer;
}

button[type="submit"]:hover {
    background: #166fe5;
}


.col-inputs {
    display: flex;
    flex-direction: column;
    gap: 12px;  
}
.col-inputs input {
    width: 100%;
    padding: 11px;
    background: #f5f6f7;
    border: 1px solid #dddfe2;
    border-radius: 5px;
    font-size: 15px;
    box-sizing: border-box;
}button[type="submit"]:hover {
    background: #3f7ecf; 
    transform: scale(1.03); 
    transition: 0.2s ease;
}
@media (max-width: 768px) {

    .main-container {
        flex-direction: column;
        padding: 20px;
        text-align: center;
    }

    .hero-content {
        width: 100%;
    }

  
    .image-grid {
        position: static;
        display: flex;
        flex-direction: column;
        gap: 10px;
        height: auto;
    }

    .image-grid img {
        position: static !important;
        width: 100%;
        height: auto;
    }

    .circle-profile {
        position: static;
        margin: auto;
    }

    .fb-card {
        width: 100%;
        max-width: 400px;
    }
}




</style>
</head>
<body>

<div class="main-container">
    
    <div class="hero-content">
        <div class="text-side">
            <h1>Explorez les sujets <br> que <span>vous aimez.</span></h1>
        </div>
        
        <div class="image-grid">
            <img src="page9.jpg" class="img-1" alt="Skater">
            <img src="page6.jpg" class="img-2" alt="Knot">
            <img src="page3.jpg" class="img-3" alt="Tickets">
            <div class="circle-profile">
                <img src="page7.jpg" alt="User">
            </div>
        </div>
    </div>

    <div class="form-side">
        <div class="fb-card">
            <h2 class="h4 fw-bold">Créer un compte</h2><br>
        
            <form action="register.php" method="POST">
                <div class="row-inputs">
                    <input type="text" name="nom" placeholder="Nom" required>
                    <input type="text" name="prenom" placeholder="Prénom" required>
                </div>

                <div class="col-inputs">
                  <input type="email"  name="contact" placeholder="Email">
                      <?php if (!empty($email_error)): ?>
                    <div style="color:red; font-size:13px; margin-top:5px;">
                  <?php echo $email_error; ?>
                  </div>
                  <?php endif; ?>
                 
                  <input type="password"  name="password" placeholder="Password">
                   <?php if (!empty($password_error)): ?>
                   <div style="color:red; font-size:13px; margin-top:5px;">
                        <?php echo $password_error; ?>
                    </div>
                  <?php endif; ?>
                </div>

                <div class="label-small">Date de naissance</div>
                <div class="row-selects">
                    <select name="annee"><?php getYears(1970); ?></select>
                    <select name="mois"><?php getMonths(); ?></select>
                    <select name="jour"><?php getDays(); ?></select>
                </div>

                <div class="label-small">Genre</div>
                <div class="row-gender">
                    <label class="gender-box">
                        <span>Femme</span>
                        <input type="radio" name="genre" value="1">
                    </label>
                    <label class="gender-box">
                        <span>Homme</span>
                        <input type="radio" name="genre" value="0">
                    </label>
                </div>

                <button type="submit">S'inscrire</button>
            </form>
        </div>
    </div>
</div>



</body>
</html>