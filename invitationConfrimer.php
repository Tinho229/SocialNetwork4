<?php

    require_once './Invitation.php' ;
    session_start() ;
    $invitationAccept = new Invitation() ;
    $invitationAccept->acceptUsers($_GET["idinvite"] , $_SESSION["id"],  $_GET["usersSendDemande"] , $_GET["check"]);

?>