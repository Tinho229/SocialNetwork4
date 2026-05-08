<?php


    /*create table invitation(
    
    CREATE TABLE invitation(	
    idinvitation INT NOT NULL AUTO_INCREMENT,
    dateinvite datetime NOT  NULL, 
 	idpersonnequiajoute INT NOT NULL, 
 	iduserajouter INT NOT NULL,
    PRIMARY KEY(idinvitation),
    FOREIGN KEY(idpersonnequiajoute) REFERENCES users(idusers),
    FOREIGN KEY(iduserajouter) REFERENCES users(idusers)

) ;
    
 ) ;*/
    require_once './ConnexionDB.php' ;
    class Invitation {
        public function __construct() {
            
        }

        public function inviteUsers($date ,$quiajoute, $quiIlajouter ) {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            $requestnombreinvite = $pdo->prepare("SELECT * FROM invitation WHERE idpersonnequiajoute=$quiajoute AND iduserajouter=$quiIlajouter  ") ;
            $requestnombreinvite->execute();
            $requestnombreinvite = $requestnombreinvite->rowCount() ;
            if ($requestnombreinvite == 0) {
                $inviteSucces = $pdo->prepare("INSERT INTO invitation(dateinvite, idpersonnequiajoute, iduserajouter) VALUES(?, ?, ?)") ;
                $inviteSucces->execute(array($date, $quiajoute, $quiIlajouter)) ;
            }
            else {

                $inviteSucces = $pdo->prepare("DELETE FROM invitation WHERE idpersonnequiajoute=$quiajoute AND iduserajouter=$quiIlajouter") ;
                $inviteSucces->execute() ;
            } 

            header("Location: InvitationsAll.php") ;
        }


        public function listInvitation() {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            session_start() ;
            $idusers = $_SESSION["id"] ;
            $requestlist = $pdo->prepare("SELECT * FROM invitation WHERE iduserajouter=$idusers") ;
            $requestlist->execute() ;
            

            $lists = $requestlist->fetchAll(PDO::FETCH_OBJ) ;
            foreach($lists as $elementlist) {
                $idusersWhoInvite =  $elementlist->idpersonnequiajoute ;
                $users = $pdo->prepare("SELECT * FROM users WHERE idusers=$idusersWhoInvite") ;
                $users->execute() ;
                $users = $users->fetchAll(PDO::FETCH_OBJ) ;
                foreach($users as $user) {
                        echo "$user->firstName ";
                        echo "$user->lastName <br>";
                        echo "Invitaion envoyé le : $elementlist->dateinvite ";
                        echo "<a href='./invitationConfrimer.php?idinvite=$elementlist->idinvitation&check=1&usersSendDemande=$elementlist->idpersonnequiajoute'>Confrimer</a>" ;
                        echo "<a href='./invitationDelete.php?idinvite=$elementlist->idinvitation&check=2&usersSendDemande=$elementlist->idpersonnequiajoute'>Delete</a>" ;
                    
                }

            }
            
}

        public function acceptUsers($idinvite , $userajouter ,$iduserwhoinvite, $check) {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            if ($check == 1) {

                $requesic = $pdo->prepare("SELECT * FROM invitation WHERE idinvitation=$idinvite");
                $requesic->execute() ;
                $confrime = $requesic->fetchAll(PDO::FETCH_OBJ) ;
                foreach ($confrime as $confrimed) {
                    $useradd = $iduserwhoinvite  ; 	 	
                    $requesic = $pdo->prepare("SELECT * FROM amies WHERE idpersonnequiajoute=$useradd AND iduserajouter=$userajouter ") ;
                    $requesic->execute() ;
                    if($requesic->rowCount() == 0) {
                       
                        $requesil = $pdo->prepare("INSERT INTO lienamies(idlienamie, idpersonnequiajoute, iduserajouter) VALUES (?, ?, ?)") ;
                        $requesic = $pdo->prepare("INSERT INTO amies(idlienamie, idpersonnequiajoute, iduserajouter) VALUES (?, ?, ?)") ;
                        $requesim = $pdo->prepare("INSERT INTO message(idlienamie, idpersonnequiajoute, iduserajouter) VALUES (?, ?,?)") ;
                        $requesil->execute(array($idinvite, $useradd , $userajouter)) ;
                        $requesic->execute(array($idinvite, $useradd , $userajouter)) ;
                        $requesim->execute(array($idinvite ,$useradd , $userajouter)) ;
                        $requesid = $pdo->prepare("DELETE FROM invitation WHERE idinvitation=$idinvite") ;
                        $requesid->execute() ;
                    }       
                }
                header("Location: amies.php") ; 
            }
            
            elseif($check == 2) {
                $requesic = $pdo->prepare("DELETE FROM invitation WHERE idinvitation=$idinvite") ;
                $requesic->execute() ;
                header("Location: InvitationSee.php") ;
            }
        }
        
    }


?>