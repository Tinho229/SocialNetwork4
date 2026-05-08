<?php 
    require_once './ConnexionDB.php' ;

    class Commentaire {

        private string $comments ;

        public function __construct() {
            
        }

        public function createCommentaire($content , $dateComment, $idusers, $idposts) {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            $request = $pdo->prepare("INSERT INTO comments(contentcomments, datecomment, idusers, idposts) VALUES (:contentcomments, :datecomment, :idusers, :idposts)");
            $request->execute( array(
                "contentcomments" => $content,
                "datecomment" => $dateComment,
                "idusers" => $idusers,
                "idposts" => $idposts
            )) ;
            header("Location: acceuil.php") ;
           
        }

        public function readCommentOfPost($idpost) {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
                $request = $pdo->prepare("SELECT * FROM comments WHERE idposts=:idposts ") ;
                $request->execute(array("idposts" => $idpost )) ;
                $comments = $request->fetchAll(PDO::FETCH_OBJ);
                foreach ($comments as $comment) {
                    $userscurrent = $comment->idusers ;
                    
                   
                    $ipc = $comment->idposts ;
                    $idc = $comment->idcomments ;
                    $requestusers = $pdo->prepare("SELECT firstName , lastName FROM users WHERE idusers=$userscurrent") ;
                    $requestusers->execute() ;
                    $users = $requestusers->fetchAll(PDO::FETCH_OBJ);
                    foreach ($users as $user) {
                       echo "<div class='comment-item'>";
                       $formattedDate = 'Commenté le ' . date('d/m/Y à H:i', strtotime($comment->datecomment));
                       echo "  <div class='comment-author'>" . htmlspecialchars($user->firstName . ' ' . $user->lastName) . " <span style='color: var(--text-secondary); font-weight: normal; font-size: 11px; margin-left: 8px;'>" . htmlspecialchars($formattedDate) . "</span></div>";
                       echo "  <div class='comment-content'>" . htmlspecialchars($comment->contentcomments) . "</div>";
                       if( isset($_SESSION["id"]) && $_SESSION["id"] == $comment->idusers ) {
                           echo "  <div class='comment-actions'>";
                           echo "      <a href='./commentsupdate.php?idposts=$ipc&idcomments=$idc'><i class='fa-solid fa-pen'></i> Modifier</a>";
                           echo "      <a href='./deletecomment.php?idposts=$ipc&idcomments=$idc' class='delete'><i class='fa-solid fa-trash'></i> Supprimer</a>";
                           echo "  </div>";
                       }
                       echo "</div>";
                    }
                
            }
            
        }

        public function updateCommentOfPost($content, $idcomments) {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            $requestupdate = $pdo->prepare("UPDATE comments SET contentcomments=:contentcomments WHERE idcomments=:idcomments") ;
            $requestupdate->execute(array(
                "contentcomments" => $content,
                "idcomments" => $idcomments
            )) ;

            header("Location: acceuil.php");
        }

        public function deleteComment() {

        }
    }

?>