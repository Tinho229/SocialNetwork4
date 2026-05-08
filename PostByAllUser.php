<?php


    require_once './ConnexionDB.php' ;
    require_once './Commentaire.php' ;
   
    class PostByAllUser {
        private int $idusers ;
        private string $title;
        private string $contentposte;
        private $datepost;
        public function __construct() {
            
        }

        public function readAllPost() {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            $requestpost = $pdo->prepare("SELECT * FROM `posts` ORDER BY datepost DESC");
            $requestpost->execute();
            $allPosts = $requestpost->fetchAll(PDO::FETCH_OBJ);
            echo '<div class="posts-feed">';
            foreach ($allPosts as $allPost) {
                $this->datepost = $allPost->datepost;
                $this->idusers = $allPost->idusers ;
                $this->title = $allPost->title ;
                $this->contentposte = $allPost->contentposte ;
                $ipc = $allPost->idposts ;
                $ipu = $this->idusers ;
                
                $requestlike  = $pdo->prepare("SELECT idlike FROM likpost WHERE idposts=$ipc");
                $requestlike->execute() ;
                $like = $requestlike->rowCount();

                $requestuser = $pdo->prepare("SELECT firstName, lastName FROM `users` WHERE idusers=$allPost->idusers");
                $requestuser->execute();
                $user = $requestuser->fetch(PDO::FETCH_OBJ);
                
                $firstName = $user ? $user->firstName : 'Inconnu';
                $lastName = $user ? $user->lastName : '';
                $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));

                echo '<div class="glass-card">';
                echo '  <div class="post-header">';
                echo '      <div class="post-author">';
                echo '          <div class="author-avatar">' . $initials . '</div>';
                echo '          <div class="author-info">';
                echo '              <h3>Auteur : ' . htmlspecialchars($firstName . ' ' . $lastName) . '</h3>';
                $formattedDate = 'Posté le ' . date('d/m/Y à H:i', strtotime($this->datepost));
                echo '              <span>' . htmlspecialchars($formattedDate) . '</span>';
                echo '          </div>';
                echo '      </div>';
                
                if(isset($_SESSION["id"]) && $_SESSION["id"] == $this->idusers ) {
                    echo '      <div class="post-actions">';
                    echo '          <a href="./posteditbyuser.php?idposts='.$ipc.'&iduser='.$ipu.'" class="btn btn-primary"><i class="fa-solid fa-pen"></i></a>';
                    echo '          <a href="./postdeletebyuser.php?idposts='.$ipc.'&iduser='.$ipu.'" class="btn btn-danger"><i class="fa-solid fa-trash"></i></a>';
                    echo '      </div>';
                }
                echo '  </div>';

                echo '  <h2 class="post-title">' . htmlspecialchars($this->title) . '</h2>';
                echo '  <div class="post-content">' . nl2br(htmlspecialchars($this->contentposte)) . '</div>';
                
                echo '  <div class="post-actions">';
                echo '      <a href="like.php?idposts='.$ipc.'" class="btn btn-primary"><i class="fa-regular fa-thumbs-up"></i> Like (' . $like . ')</a>';
                echo '      <a href="./commentaireOnePost.php?postchoice='.$allPost->idposts.'" class="btn btn-primary"><i class="fa-regular fa-comment"></i> Voir plus</a>';
                echo '  </div>';

                echo '  <div class="comments-section">';
                $readcomm = new Commentaire();
                $readcomm->readCommentOfPost($allPost->idposts) ;

                echo '      <form action="comments.php?idposts='.$ipc.'&iduser='.$ipu.'" method="POST" class="comment-form">';
                echo '          <input type="text" class="comment-input" placeholder="Ajouter un commentaire..." name="comment" required>';
                echo '          <button type="submit" class="btn btn-success"><i class="fa-solid fa-paper-plane"></i></button>';
                echo '      </form>';
                echo '  </div>';
                echo '</div>';
            }
            echo '</div>';
        }





        public function readAllMyPost() {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            $requestpost = $pdo->prepare("SELECT * FROM `posts` WHERE idusers=:idusers ORDER BY datepost DESC");
            $requestpost->execute(array( "idusers" => $_SESSION["id"]));
            $allPosts = $requestpost->fetchAll(PDO::FETCH_OBJ);
            echo '<div class="posts-feed">';
            foreach ($allPosts as $allPost) {
                $this->datepost = $allPost->datepost;
                $this->idusers = $allPost->idusers ;
                $this->title = $allPost->title ;
                $this->contentposte = $allPost->contentposte ;
                $ipc = $allPost->idposts ;
                $ipu = $this->idusers ;

                $requestuser = $pdo->prepare("SELECT firstName, lastName FROM `users` WHERE idusers=$allPost->idusers");
                $requestuser->execute();
                $user = $requestuser->fetch(PDO::FETCH_OBJ);
                
                $firstName = $user ? $user->firstName : 'Inconnu';
                $lastName = $user ? $user->lastName : '';
                $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));

                echo '<div class="glass-card">';
                echo '  <div class="post-header">';
                echo '      <div class="post-author">';
                echo '          <div class="author-avatar">' . $initials . '</div>';
                echo '          <div class="author-info">';
                echo '              <h3>Auteur : ' . htmlspecialchars($firstName . ' ' . $lastName) . '</h3>';
                $formattedDate = 'Posté le ' . date('d/m/Y à H:i', strtotime($this->datepost));
                echo '              <span>' . htmlspecialchars($formattedDate) . '</span>';
                echo '          </div>';
                echo '      </div>';
                
                echo '      <div class="post-actions">';
                echo '          <a href="./posteditbyuser.php?idposts='.$ipc.'&iduser='.$ipu.'" class="btn btn-primary"><i class="fa-solid fa-pen"></i></a>';
                echo '          <a href="./postdeletebyuser.php?idposts='.$ipc.'&iduser='.$ipu.'" class="btn btn-danger"><i class="fa-solid fa-trash"></i></a>';
                echo '      </div>';
                echo '  </div>';

                echo '  <h2 class="post-title">' . htmlspecialchars($this->title) . '</h2>';
                echo '  <div class="post-content">' . nl2br(htmlspecialchars($this->contentposte)) . '</div>';
                
                echo '  <div class="post-actions">';
                echo '      <a href="./commentaire.php?articlechoice='.$allPost->idposts.'" class="btn btn-primary"><i class="fa-regular fa-comment"></i> Voir plus</a>';
                echo '  </div>';

                echo '  <div class="comments-section">';
                echo '      <form action="comments.php?idposts='.$ipc.'&iduser='.$ipu.'" method="POST" class="comment-form">';
                echo '          <input type="text" class="comment-input" placeholder="Ajouter un commentaire..." name="comment" required>';
                echo '          <button type="submit" class="btn btn-success"><i class="fa-solid fa-paper-plane"></i></button>';
                echo '      </form>';
                echo '  </div>';
                echo '</div>';
            }
            echo '</div>';
        }
    

        public function createOnePost($title , $contentposte, $datepost , $idusers) {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            $request = $pdo->prepare("INSERT INTO posts(title, contentposte, datepost, idusers)  VALUES (:title, :contentposte, :datepost, :idusers)");
            $request->bindValue("title" , $title ) ;
            $request->bindValue("contentposte" ,  $contentposte ) ;
            $request->bindValue("datepost" , $datepost ) ;
            $request->bindValue("idusers" ,  $idusers) ;
            $request->execute() ;
            header("Location: acceuil.php");



        }

        public function updatePost($title , $contentposte ,  $idposts) {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            $request = $pdo->prepare("UPDATE posts SET title=:title , contentposte=:contentposte WHERE idposts=:idposts") ;
            $request->execute(
            array(
                "title" => $title , 
                "contentposte" => $contentposte,
                 "idposts" => $idposts ) 
            ) ;
            header("Location: acceuil.php") ;
        }
    } 


?>