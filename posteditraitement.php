<?php 

    session_start() ;
    require_once './PostByAllUser.php' ;
    $editpost = new PostByAllUser();
    $editpost->updatePost($_POST["title"], $_POST["postedit"], $_SESSION["idposts"]) ;


?>