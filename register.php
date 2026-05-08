<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Inscription - Social Network</title>
</head>
<body>
    <div class="auth-container">
        <div class="glass-card auth-form">
            <h2 style="text-align: center; margin-bottom: 25px; color: var(--text-primary);"><i class="fa-solid fa-user-plus" style="color: var(--accent);"></i> Créer un compte</h2>
            <form action="./traitementRegister.php" method="POST">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; color: var(--text-secondary); font-size: 14px;">Prénom</label>
                    <input type="text" name="firstName" placeholder="Votre prénom" required>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; color: var(--text-secondary); font-size: 14px;">Nom de famille</label>
                    <input type="text" name="lastName" placeholder="Votre nom" required>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; color: var(--text-secondary); font-size: 14px;">Adresse e-mail</label>
                    <input type="email" name="email" placeholder="nom@exemple.com" required>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display:block; margin-bottom: 5px; color: var(--text-secondary); font-size: 14px;">Mot de passe</label>
                    <input type="password" name="psw" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> S'inscrire</button>
                <a href="./login.php">Avez-vous déjà un compte ? Connectez-vous</a>
            </form>
        </div>
    </div>
</body>
</html>