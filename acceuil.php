<?php 
session_start();
if (!isset($_SESSION["email"]) || empty($_SESSION["email"]) || !isset($_SESSION["password"]) || empty( $_SESSION["password"])) {
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if (isset($_POST["logout"])){
        session_unset(); 
        session_destroy();
        header("Location: register.php"); 
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Social Network</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <a href="#" class="logo"><i class="fa-solid fa-earth-americas"></i> SocialNet</a>
        <nav> 
            <ul>
                <li><a href="#"><i class="fa-solid fa-house"></i> Accueil</a></li>
                <li><a href="./readMyPost.php"><i class="fa-solid fa-list"></i> Mes Posts</a></li>
                <li><a href="./postspublication.php"><i class="fa-solid fa-pen-to-square"></i> Publier</a></li>
                <li><a href="./InvitationsAll.php"><i class="fa-solid fa-user"></i>Faire des Amies</a></li>
            </ul>
        </nav>

        <div class="header-user">
            <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
                <button class="btn-logout" name="logout" type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                </button>
            </form>
        </div>
    </header>

    <div class="container">
        <div class="welcome-banner">
            <h2>Bienvenue sur votre fil d'actualité</h2>
            <p>Découvrez ce que vos amis ont partagé aujourd'hui.</p>
        </div>
        
        <?php 
            require_once 'PostByAllUser.php' ;
            $posts = new PostByAllUser();
            $posts->readAllPost() ;
        ?>
    </div>
</body>
</html>