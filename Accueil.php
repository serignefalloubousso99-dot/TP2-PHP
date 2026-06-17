<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Mon Site PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Mon Site Web PHP</h1>
    <span>Bienvenue !</span>
</header>

<nav>
    <a href="Accueil.php">Accueil</a>
    <a href="SendURL.php">Test URL</a>
    <a href="index.php">Connexion</a>
    <a href="inscriptionEtudiant.php">Inscription</a>
    <a href="AjouterProduit.php">Produits</a>
</nav>

<div class="contenu">
    <h2>Bienvenue sur mon site</h2>
    <p>
        Ce site a été réalisé dans le cadre du TP N°2 de PHP. Il permet d'explorer
        la transmission de données entre pages web en PHP, à travers les URLs et les formulaires.
    </p>
    <p>
        Vous pouvez naviguer entre les différentes pages grâce au menu ci-dessus.
        Chaque page correspond à un exercice du TP.
    </p>

    <div class="carte">
        <div class="carte-item">
            <h3>Transmission URL</h3>
            <p>Envoyer des données via l'URL entre deux pages PHP.</p>
        </div>
        <div class="carte-item">
            <h3>Authentification</h3>
            <p>Formulaire de connexion avec vérification des identifiants.</p>
        </div>
        <div class="carte-item">
            <h3>Inscription</h3>
            <p>Formulaire complet d'inscription étudiant avec photo.</p>
        </div>
        <div class="carte-item">
            <h3>Produits</h3>
            <p>Gestion d'ajout de produit avec plusieurs photos.</p>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2024 - TP PHP - Tous droits réservés</p>
</footer>

</body>
</html>
