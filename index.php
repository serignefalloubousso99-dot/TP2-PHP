<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-connexion">

<div class="formulaire-boite">
    <h1>Connexion</h1>
    <p class="sous-titre">Entrez vos identifiants pour accéder au site</p>

    <?php
    // Afficher un message d'erreur si on revient depuis verifAuthent.php
    if (isset($_GET['erreur']) && $_GET['erreur'] == '1') {
        echo '<div class="erreur-msg">Login ou mot de passe incorrect. Veuillez réessayer.</div>';
    }
    ?>

    <form action="verifAuthent.php" method="POST">

        <div class="champ">
            <label for="login">Login</label>
            <input type="text" id="login" name="login" placeholder="Entrez votre login" required>
        </div>

        <div class="champ">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" placeholder="Entrez votre mot de passe" required>
        </div>

        <button type="submit" class="btn-connexion">Se connecter</button>

    </form>
</div>

</body>
</html>
