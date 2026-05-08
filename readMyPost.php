<?php 
    require_once './PostByAllUser.php';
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
    <title>Mes Posts - Social Network</title>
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
        <div class="welcome-banner">
            <h2>Mes Publications</h2>
            <p>Retrouvez et gérez tout ce que vous avez partagé.</p>
        </div>
        <?php 
            $postpub = new PostByAllUser() ;
            $postpub->readAllMyPost(); 
        ?>
    </div>
</body>
</html>
