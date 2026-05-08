<?php 

        session_start();
        require_once './PostByAllUser.php' ;
        $postpublication = new PostByAllUser();
        $postpublication->createOnePost($_POST["title"], $_POST["postedit"], date("Y-m-d H:i:s"), $_SESSION["id"] ) ;


?>