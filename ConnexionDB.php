<?php 

    class ConnexionDB {
        private  $pdo ; 
        public function __construct() {
            try {
                $this->pdo = new PDO('mysql:server=localhost;dbname=socialnetwork' , 'root' , '');
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
                
                
            } catch (\Throwable $th) {
                throw $th;
            }  
            
            
        }

        public function getConnexion () {
           return  $this->pdo;

        }
        
    }

?>