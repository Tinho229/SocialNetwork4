<?php 



/*  CREATE TABLE comments(
    
    idcomments INT NOT NULL AUTO_INCREMENT,
    contentcomments VARCHAR(50) NOT NULL,
    datecomment DATETIME NOT NULL,
    idusers int,
    idposts int ,
    PRIMARY KEY (idcomments) ,
    FOREIGN KEY(idusers) REFERENCES users(idusers),
    FOREIGN KEY(idposts) REFERENCES posts(idposts)

);
    
*/
    session_start();
    require_once './Commentaire.php' ;
    $newCommentaire = new Commentaire();
    $newCommentaire->createCommentaire($_POST["comment"] , date("Y-m-d H:i:s"), $_SESSION["id"], $_GET["idposts"]);

?>
    