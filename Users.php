<?php 
    require_once './ConnexionDB.php' ;
    
    class Users {

        
        private string $firstName ;
        private string $lastName;
        private string $email ;
        private string $password ;

        public function __construct() {
            
        }

        public function registerUser($firstName, $lastName, $email,  $password ) {
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            $request = $pdo->prepare("INSERT INTO users(firstName, 	lastName, 	email, 	psw) VALUES (:firstName, :lastName, :email, :psw)");
            $request->execute(array("firstName" => $firstName, "lastName" =>$lastName , "email" => $email, "psw" => $password));
            header("Location: login.php") ;
        }

        public function LoginUser($email , $password) {
            
            $connexion = new ConnexionDB() ;
            $pdo = $connexion->getConnexion();
            $request = $pdo->prepare("SELECT idusers, firstName, lastName,email,  psw FROM `users`") ;
            $request->execute() ;
            $users = $request->fetchAll(PDO::FETCH_OBJ) ;
            foreach($users as $user){
            $mail = $user->email ;
            $psw = $user->psw ;
            if (empty($email) || empty($password) ) {
                echo "vous devez remplir tous les champs" ;
                
            }
            if($email != $mail || $password != $psw ){
                echo "vous n'êtes pas celui que vous prétendez etre"; 
            }

            if($email  == $mail && $password == $psw) {
                session_start() ;
                $_SESSION["id"] = $user->idusers ;
                $_SESSION["firstName"] = $user->firstName ;
                $_SESSION["lastName"] = $user->lastName ;
                $_SESSION["email"] = $mail ;
                $_SESSION["password"] = $psw ;
                header("Location: acceuil.php") ;
                break ; 
        } 

        }

        }
}

?>