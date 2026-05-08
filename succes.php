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

try { 
    $pdo = new PDO("mysql:server=localhost;dbname=blog", 'root' , '') ;
    $pdo->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
} catch (\Throwable $th) {
    throw $th;
}

$ids = isset($_SESSION["id"]) ? $_SESSION["id"] : 0;
$request = $pdo->query("SELECT title, description, message, datepost FROM `article` WHERE id = $ids ORDER BY datepost desc");
$articles = $request->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Membre - Social Network</title>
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
            <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
                <button class="btn-logout" name="logout" type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                </button>
            </form>
        </div>
    </header>

    <div class="container">
        <div class="welcome-banner">
            <h2>Bonjour <span style="color: var(--accent);"><?php echo htmlspecialchars($_SESSION["username"]); ?></span></h2>
            <p>Vous êtes connecté à votre espace membre. Que souhaitez-vous faire aujourd'hui ?</p>
            <div style="margin-top: 20px; display: flex; gap: 15px; justify-content: center;">
                <a href="./post-article.php" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> Créer un article</a>
                <a href="./blog.php" class="btn btn-primary" style="background-color: rgba(255,255,255,0.1);"><i class="fa-solid fa-book-open"></i> Consulter les Blogs</a>
            </div>
        </div>

        <h2 style="margin-bottom: 25px; border-bottom: 1px solid var(--card-border); padding-bottom: 10px;">Vos Articles de Blog</h2>
        
        <?php if (count($articles) > 0): ?>
            <div class="posts-grid">
            <?php foreach($articles as $article): ?>
                <div class="glass-card">
                    <div class="post-header">
                        <div class="post-author">
                            <div class="author-avatar"><?php echo strtoupper(substr($_SESSION["username"], 0, 2)); ?></div>
                            <div class="author-info">
                                <h3>Auteur : <?php echo htmlspecialchars($_SESSION["username"]); ?></h3>
                                <?php $formattedDate = isset($article->datepost) ? 'Posté le ' . date('d/m/Y à H:i', strtotime($article->datepost)) : 'Article de Blog'; ?>
                                <span><?php echo htmlspecialchars($formattedDate); ?></span>
                            </div>
                        </div>
                    </div>
                    <h2 class="post-title"><?php echo htmlspecialchars($article->title); ?></h2>
                    <div class="post-content" style="color: var(--accent); font-weight: 500; margin-bottom: 10px;"><?php echo nl2br(htmlspecialchars($article->description)); ?></div>
                    <div class="post-content"><?php echo nl2br(htmlspecialchars($article->message)); ?></div>
                </div>
            <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="glass-card" style="text-align: center; padding: 40px;">
                <i class="fa-solid fa-folder-open" style="font-size: 48px; color: var(--text-secondary); margin-bottom: 15px;"></i>
                <h3>Vous n'avez pas encore publié d'articles</h3>
                <p style="color: var(--text-secondary); margin-top: 10px;">Créez votre premier article pour partager vos idées.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
