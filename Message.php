

<?php 

/*CREATE TABLE message( 
	idmessage INT NOT NULL AUTO_INCREMENT,
    idlienamie INT NOT NULL,
    idpersonnequiajoute INT NOT NULL,
    iduserajouter INT NOT NULL,
    PRIMARY KEY(idmessage),
    FOREIGN KEY( idlienamie ) REFERENCES lienamies( idlienamie ),
    FOREIGN KEY(idpersonnequiajoute) REFERENCES users(idusers),
    FOREIGN KEY(iduserajouter) REFERENCES users(idusers)
    
);*/
        require_once './ConnexionDB.php' ;
        class Message {
            public function __construct() {
                
            }
           
            public function send($idbulleconversation, $send , $receive, $content , $date) {
                $connexion = new ConnexionDB() ;
                $pdo = $connexion->getConnexion();
                $request = $pdo->prepare("INSERT INTO saveallmesage(idbulleconversation, sender, receive, content, datesend) VALUES (?, ?, ?, ?, ?)") ;
                $request->execute(array($idbulleconversation, $send , $receive, $content , $date));

               header("Location: messageBetweenUser.php?messagebetweenuser=$idbulleconversation&envoyera=$receive") ;
            }

            public function readmessage() {
                $connexion = new ConnexionDB() ;
                $pdo = $connexion->getConnexion();
                $read = $_GET["messagebetweenuser"] ;
                $request = $pdo->prepare("SELECT * FROM saveallmesage WHERE idbulleconversation=$read ORDER BY datesend ASC") ;
                $request->execute();
                $AllMessage = $request->fetchAll(PDO::FETCH_OBJ) ;
                foreach ($AllMessage as $message) {
                    if($message->sender == $_SESSION["id"] ) {
                        echo   'Vous :' . $message->content .'<br> ' ;
                    }
                    else {
                        $user = $message->sender ;
                        $request = $pdo->prepare("SELECT * FROM users WHERE idusers=$user") ;
                        $request->execute();
                        $users = $request->fetchAll(PDO::FETCH_OBJ) ;
                        foreach ( $users as $user) {
                            echo   $user->firstName . ':' . $message->content . ' <br>' ;
                        }
                    }

                }

            }
        }
        
?>