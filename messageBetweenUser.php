<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message</title>
</head>
<body>
        <form action="./sendmessage.php" method="POST">
            <input type="text" name="messagesend" placeholder="envoyer un message">
            <button type="submit">Envoyer</button>
        </form>
</body>
</html>

<?php 

    session_start() ;
    require_once './Message.php' ;
    $_SESSION["messagebetweenuser"] = $_GET["messagebetweenuser"] ;
    $_SESSION["envoyera"] = $_GET["envoyera"] ;
    $listMessage = new Message() ;
    $listMessage->readmessage();
    

?>