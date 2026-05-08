<?php 
    session_start();
    if (!isset($_SESSION["email"])) {
        header("Location: login.php");
        exit();
    }
    if (isset($_GET["idcomments"])) {
        $_SESSION["idpc"] = $_GET["idcomments"];
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Commentaire - Social Network</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <a href="acceuil.php" class="logo"><i class="fa-solid fa-earth-americas"></i> SocialNet</a>
        <nav> 
            <ul>
                <li><a href="acceuil.php"><i class="fa-solid fa-house"></i> Accueil</a></li>
            </ul>
        </nav>
        <div class="header-user">
            <a href="acceuil.php" class="btn btn-primary" style="background: transparent; border: 1px solid var(--text-secondary);"><i class="fa-solid fa-arrow-left"></i> Retour</a>
        </div>
    </header>

    <div class="container">
        <div class="glass-card" style="max-width: 500px; margin: 0 auto;">
            <h2 class="post-title" style="margin-bottom: 25px;"><i class="fa-solid fa-pen-to-square" style="color: var(--accent);"></i> Modifier le commentaire</h2>
            <form action='./commentsupdatetraitement.php' method='POST' class="auth-form" style="width: 100%;">
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom: 5px; color: var(--text-secondary);">Votre nouveau commentaire</label>
                    <textarea name='comment' rows="4" required style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid var(--card-border); padding: 12px 15px; border-radius: 8px; color: white; outline: none; font-size: 15px; font-family: 'Inter', sans-serif; resize: vertical;" placeholder='Entrez un Commentaire'></textarea>
                </div>
                <button type='submit' class="btn btn-success" style="width: 100%; padding: 12px; font-size: 16px;"><i class="fa-solid fa-check"></i> Enregistrer le commentaire</button>
            </form>
        </div>
    </div>
</body>
</html>