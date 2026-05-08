<?php   
    require_once './ConnexionDB.php' ;
    class AmiesUsers {

        public function __construct() {
           
        }

        public function listAmis() {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            session_start(); 
            $iduser = $_SESSION["id"] ;
            $requestamies = $pdo->prepare("SELECT * FROM amies WHERE iduserajouter=$iduser or idpersonnequiajoute=$iduser") ;  
            $requestamies->execute() ;
            $listAmies = $requestamies->fetchAll(PDO::FETCH_OBJ) ;
            echo "Mes amies :<br>";
            foreach ($listAmies as $amie) {
                $amiesc = $amie->idlienamie  ;
                $requestliensAmies = $pdo->prepare("SELECT * FROM lienamies WHERE idlienamie=$amiesc") ; 
                $requestliensAmies->execute() ;
                $listliensamies = $requestliensAmies->fetchAll(PDO::FETCH_OBJ) ; 
                foreach ($listliensamies as $listliensamie) {
                    if($listliensamie->iduserajouter == $_SESSION["id"] ) {
                        $users = $pdo->prepare("SELECT * FROM users WHERE idusers=$listliensamie->idpersonnequiajoute") ;
                        $users->execute() ;
                        $users = $users->fetchAll(PDO::FETCH_OBJ);
                        foreach ($users as $user) {
                        echo "$user->firstName " ;
                        echo "$user->lastName" ;
                        echo "<a href='./messageBetweenUser.php?messagebetweenuser=$amie->idlienamie&envoyera=$listliensamie->idpersonnequiajoute'>Message</a>" ;
                        
                        }
                         
                    }

                    elseif ($listliensamie->idpersonnequiajoute == $_SESSION["id"]) {
                        $users = $pdo->prepare("SELECT * FROM users WHERE idusers=$listliensamie->iduserajouter") ;
                        $users->execute() ; 
                        $users = $users->fetchAll(PDO::FETCH_OBJ);
                        foreach($users as $user) {
                            echo "$user->firstName " ;
                            echo "$user->lastName" ; 
                            echo "<a href='./messageBetweenUser.php?messagebetweenuser=$amie->idlienamie&envoyera=$listliensamie->iduserajouter'>Message</a>" ; 
                        }
                    }
                }

            }	
            
        
        }

        public function message() {
           
        }
    }

?>