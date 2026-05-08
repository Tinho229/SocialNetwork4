<?php
    require_once './ConnexionDB.php';
    session_start() ;
    $connexion = new ConnexionDB() ;
    $pdo = $connexion->getConnexion();
    $ids = $_SESSION["id"];
    $idps = $_GET["idposts"];
    $requestlike  = $pdo->prepare("SELECT idlike FROM likpost WHERE  idposts=$idps");
    $requestlike->execute() ;
    $checklike  = $pdo->prepare("SELECT idlike FROM likpost WHERE idposts=$idps and idusers=$ids");
    $checklike->execute() ;
    $nombrelikeusers = $checklike->rowCount() ;
    print_r( $nombrelikeusers ) ;
    if($nombrelikeusers == 0) {
        $ins = $pdo->prepare("INSERT INTO  likpost(idusers, idposts) VALUES (?,?)") ;
        $ins->execute(array($_SESSION["id"] , $_GET["idposts"])) ;
    }

    else {
        $dellike = $pdo->prepare("DELETE FROM likpost WHERE idposts=$idps AND idusers=$ids") ;
        $dellike->execute() ; 
    }

   
    header("Location: acceuil.php") ;
 
    
?>