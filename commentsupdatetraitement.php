<?php 
   require_once './Commentaire.php' ;
   session_start();
   $updatecommentaire = new Commentaire() ;
   $updatecommentaire->updateCommentOfPost($_POST["comment"] , $_SESSION["idpc"]) ;
   ?>
   