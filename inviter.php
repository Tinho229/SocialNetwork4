<?php 

    require_once './Invitation.php' ;
    session_start() ;
    $invitationUser = new Invitation() ;
    $invitationUser->inviteUsers(date("Y-m-d H:i:s"), $_SESSION["id"], $_GET["useradd"]);

?>