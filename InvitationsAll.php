<?php


    /*create table invitation( idinvitation int not null auto_increment, dateinvite datetime not null , idusers int not null, PRIMARY KEY(idinvitation), FOREIGN KEY(idusers) REFERENCES users(idusers) );*/
    /*    require_once './ConnexionDB.php' ;
    $connexion = new ConnexionDB() ;
    $pdo = $connexion->getConnexion();
    session_start();
    $iduser = $_SESSION["id"] ;
    $request = $pdo->prepare("SELECT * FROM `invitation` WHERE idusers=?") ;
    $request->execute(array($iduser)) ;
    $invites = $request->fetchAll(PDO::FETCH_OBJ);
    foreach($invites as $invite) {
        $requestuser = $pdo->prepare("SELECT firstName, lastName FROM `users` WHERE idusers=$invite->idusers");
                $requestuser->execute();
                $users = $requestuser->fetchAll(PDO::FETCH_OBJ);
                foreach($users as $user) {
                $initials = strtoupper(substr($user->firstName, 0, 1) . substr($user->lastName, 0, 1));
        echo '<div class="glass-card">';
                echo '  <div class="post-header">';
                echo '      <div class="post-author">';
                echo '          <div class="author-avatar">' . $initials . '</div>';
                echo '          <div class="author-info">';
                echo '              <h3>Auteur : ' . htmlspecialchars($user->firstName . ' ' . $user->lastName) . '</h3>';
                $formattedDate = 'Invitation envoyé le : ' . date('d/m/Y à H:i', strtotime($invite->dateinvite));
                echo '              <span>' . htmlspecialchars($formattedDate) . '</span>';
                echo '          </div>';
        echo '      </div>';
    }
    

}


   */
?>
 <nav> 
            <ul>
                <li><a href="./InvitationSee.php"><i class="fa-solid fa-pen-to-square"></i> Voir Invitation</a></li>
                <li><a href="./amies.php"><i class="fa-solid fa-user"></i>Mes Amies</a></li>
            </ul>
</nav>
<?php  
   require_once './ConnexionDB.php' ;
        $connexion = new ConnexionDB() ;
        $pdo = $connexion->getConnexion();
        session_start();
        $iduser = $_SESSION["id"] ;
        $requestuser = $pdo->prepare("SELECT idusers, firstName, lastName FROM `users` WHERE idusers!=$iduser");
                $requestuser->execute();
                $users = $requestuser->fetchAll(PDO::FETCH_OBJ);
                foreach($users as $user) {
                    $userid = $user->idusers;
                    $initials = strtoupper(substr($user->firstName, 0, 1) . substr($user->lastName, 0, 1));
                    echo '<div class="glass-card">';
                            echo '  <div class="post-header">';
                            echo '      <div class="post-author">';
                            echo '          <div class="author-avatar">' . $initials . '</div>';
                            echo '          <div class="author-info">';
                            echo '              <h3>Auteur : ' . htmlspecialchars($user->firstName . ' ' . $user->lastName) . '</h3>';
                            echo "             <a href='./inviter.php?useradd=$userid'>Ajouter</a>";
                            echo '          </div>';
                    echo '      </div>';
                    
    }

?>
