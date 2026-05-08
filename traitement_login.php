<?php

session_start();

  $email=$_POST['email'];
  $password=$_POST['psw'];


try { 
    $pdo = new PDO("mysql:server=localhost;dbname=blog", 'root' , '') ;
    $pdo->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
    
    } catch (\Throwable $th) {
        throw $th;
    }

    $request = $pdo->query("SELECT id, username,  email , psw FROM `users`") ;
    $users = $request->fetchAll(PDO::FETCH_OBJ);
    print_r($request) ;
    
    foreach($users as $user)
 {
                $mail = $user->email ;
                $psw = $user->psw ;
                if (empty($email) || empty($password)) {
                echo "vous devez remplir tous les champs" ;
            }

            if($email != $mail || $password != $psw ){
                echo "vous n'êtes pas celui que vous prétendez etre";

        }

            if($email == $mail && $password == $psw) {
                $_SESSION["id"] = $user->id ;
                $_SESSION["username"] = $user->username ;
                $_SESSION["email"] = $email ;
                $_SESSION["password"] = $password ;
                header("Location: succes.php");
                break; 
        }
            
 }         
        

?>