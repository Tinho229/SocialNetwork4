<?php 

    require_once './Users.php' ;

    $user = new Users() ;
    $user->registerUser($_POST["firstName"] , $_POST["lastName"] , $_POST["email"], $_POST["psw"]) ;


?>