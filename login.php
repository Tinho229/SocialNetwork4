<?php
  session_start();
  if (isset($_SESSION["email"])) {
    header("Location: acceuil.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <title>Connexion - Social Network</title>
  <link rel="stylesheet" href="./style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="auth-container">
    <div class="glass-card auth-form">
      <h2 style="text-align: center; margin-bottom: 25px; color: var(--text-primary);"><i class="fa-solid fa-right-to-bracket" style="color: var(--accent);"></i> Connexion</h2>
      <form method="POST" action="./traitementLogin.php">
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom: 5px; color: var(--text-secondary); font-size: 14px;">Adresse e-mail</label>
            <input type="email" name="email" placeholder="nom@exemple.com" required />
        </div>
        <div style="margin-bottom: 25px;">
            <label style="display:block; margin-bottom: 5px; color: var(--text-secondary); font-size: 14px;">Mot de passe</label>
            <input type="password" name="psw" placeholder="••••••••" required />
        </div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-arrow-right-to-bracket"></i> Se connecter</button>
        <a href="./register.php">Vous n'avez pas de compte ? Inscrivez-vous</a>
      </form>
    </div>
  </div>
</body>
</html>
