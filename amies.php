<?php
    /*
    CREATE TABLE amies (
	idamies INT NOT NULL AUTO_INCREMENT,
    idlienamie INT NOT NULL,
    idusersconfrime INT NOT NULL,
    idusers INT NOT NULL,
    PRIMARY KEY(idamies),
    FOREIGN KEY(idlienamie) REFERENCES lienamies(idlienamie),
    FOREIGN KEY(idusersconfrime) REFERENCES users(idusers),
    FOREIGN KEY(idusers) REFERENCES users(idusers)
    
) ;
   
    */
    require_once './AmiesUsers.php' ;
    $listAmies = new AmiesUsers() ;
    $listAmies->listAmis();
    

?>