<?php 

    require_once './Users.php' ;

    $user = new Users() ;
    $user->LoginUser($_POST["email"] , $_POST["psw"]) ;
    

?>