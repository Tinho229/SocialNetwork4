<?php 

    session_start() ;
    require_once './Message.php' ;
    $newMessage = new Message() ;
    $newMessage->send($_SESSION["messagebetweenuser"], $_SESSION["id"] , $_SESSION["envoyera"], $_POST["messagesend"], date("Y-m-d H:i:s") ) ;
    

?>