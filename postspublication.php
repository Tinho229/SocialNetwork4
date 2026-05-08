<?php 
    session_start();
    if (!isset($_SESSION["email"])) {
        header("Location: login.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier - Social Network</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <a href="acceuil.php" class="logo"><i class="fa-solid fa-earth-americas"></i> SocialNet</a>
        <nav> 
            <ul>
                <li><a href="acceuil.php"><i class="fa-solid fa-house"></i> Accueil</a></li>
                <li><a href="./readMyPost.php"><i class="fa-solid fa-list"></i> Mes Posts</a></li>
                <li><a href="./postspublication.php"><i class="fa-solid fa-pen-to-square"></i> Publier</a></li>
                <li><a href="./"><i class="fa-solid fa-user"></i> Mon Profil</a></li>
            </ul>
        </nav>
        <div class="header-user">
            <form action="acceuil.php" method="POST">
                <button class="btn-logout" name="logout" type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                </button>
            </form>
        </div>
    </header>
    <div class="container">
        <div class="glass-card" style="max-width: 600px; margin: 0 auto;">
            <h2 class="post-title">Créer une nouvelle publication</h2>
            <form method="POST" action="./postspublicationtreatement.php" class="auth-form" style="width: 100%;">
                <div class="info-mail">
                    <label for="title" style="display:block; margin-bottom: 5px; color: var(--text-secondary);">Titre</label>
                    <input name="title" type="text" id="title" required>
                </div>
                
                <div>
                    <label for="post" style="display:block; margin-bottom: 5px; color: var(--text-secondary);">Contenu de la publication</label>
                    <textarea name="postedit" id="post" rows="5" required style="width: 100%; margin-bottom: 15px; background: rgba(0,0,0,0.2); border: 1px solid var(--card-border); padding: 12px 15px; border-radius: 8px; color: white; outline: none; font-size: 15px; font-family: 'Inter', sans-serif; resize: vertical;"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 16px;"><i class="fa-solid fa-paper-plane"></i> Publier un post</button>
            </form>
        </div>
    </div>
</body>
</html>