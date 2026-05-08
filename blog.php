<?php 
    session_start();
    if (!isset($_SESSION["email"])) {
        header("Location: login.php");
        exit();
    }
    
    try {
        $pdo = new PDO("mysql:server=localhost;dbname=blog", 'root' , '') ;
        $pdo->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
    } catch (\Throwable $th) {
        throw $th;
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs - Social Network</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <a href="succes.php" class="logo"><i class="fa-solid fa-earth-americas"></i> SocialNet</a>
        <nav> 
            <ul>
                <li><a href="succes.php"><i class="fa-solid fa-house"></i> Espace Membre</a></li>
                <li><a href="./blog.php"><i class="fa-solid fa-book-open"></i> Les Blogs</a></li>
                <li><a href="./post-article.php"><i class="fa-solid fa-pen-to-square"></i> Poster</a></li>
            </ul>
        </nav>
        <div class="header-user">
            <form action="succes.php" method="POST">
                <button class="btn-logout" name="logout" type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                </button>
            </form>
        </div>
    </header>

    <div class="container">
        <div class="welcome-banner">
            <h2>Tous les Blogs</h2>
            <p>Explorez les articles de la communauté.</p>
        </div>

        <?php
            $request = $pdo->query("SELECT idarticle, title, description, message, id, datepost FROM `article` ORDER BY datepost desc") ;
            $articles_all =  $request->fetchAll(PDO::FETCH_OBJ);
            
            echo '<div class="posts-grid">';
            foreach ($articles_all as $article) {
                $requestusername = $pdo->query("SELECT username FROM `users` WHERE id=$article->id");
                $user = $requestusername->fetch(PDO::FETCH_OBJ);
                $username = $user ? $user->username : 'Inconnu';
                $initials = strtoupper(substr($username, 0, 2));

                echo '<div class="glass-card">';
                echo '  <div class="post-header">';
                echo '      <div class="post-author">';
                echo '          <div class="author-avatar">' . $initials . '</div>';
                echo '          <div class="author-info">';
                echo '              <h3>Auteur : ' . htmlspecialchars($username) . '</h3>';
                $formattedDate = isset($article->datepost) ? 'Posté le ' . date('d/m/Y à H:i', strtotime($article->datepost)) : 'Article de Blog';
                echo '              <span>' . htmlspecialchars($formattedDate) . '</span>';
                echo '          </div>';
                echo '      </div>';
                
                if(isset($_SESSION["id"]) && $_SESSION["id"] == $article->id ) {
                    $ipc = $article->idarticle ;
                    $ipu = $article->id ;
                    echo '      <div class="post-actions">';
                    echo '          <a href="./edit-article.php?idarticle='.$ipc.'&iduser='.$ipu.'" class="btn btn-primary"><i class="fa-solid fa-pen"></i></a>';
                    echo '          <a href="./delete_article.php?idarticle='.$ipc.'&iduser='.$ipu.'" class="btn btn-danger"><i class="fa-solid fa-trash"></i></a>';
                    echo '      </div>';
                }
                echo '  </div>';

                echo '  <h2 class="post-title">' . htmlspecialchars($article->title) . '</h2>';
                echo '  <div class="post-content" style="font-weight: 500; margin-bottom: 10px; color: var(--accent);">' . nl2br(htmlspecialchars($article->description)) . '</div>';
                echo '  <div class="post-content">' . nl2br(htmlspecialchars($article->message)) . '</div>';
                
                echo '  <div class="post-actions" style="margin-top: 15px;">';
                echo '      <a href="./commentaire.php?articlechoice='.$article->idarticle.'" class="btn btn-primary"><i class="fa-regular fa-comment"></i> Commentez l\'article</a>';
                echo '  </div>';
                echo '</div>';
            }
            echo '</div>';
        ?>
    </div>
</body>
</html>