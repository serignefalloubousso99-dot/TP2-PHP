<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Envoi par URL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Mon Site Web PHP</h1>
</header>

<nav>
    <a href="Accueil.php">Accueil</a>
    <a href="SendURL.php">Test URL</a>
    <a href="inscriptionEtudiant.php">Inscription</a>
    <a href="AjouterProduit.php">Produits</a>
    <a href="index.php">Connexion</a>
</nav>

<div class="page-simple">
    <h1>Page d'envoi de données par URL</h1>

    <!-- Lien 1 : envoyer les infos d'un ami vers ReceiveURL.php -->
    <div class="bloc-lien">
        <h2>Lien 1 : Envoyer les informations de mon ami</h2>
        <p>Ce lien envoie le nom, prénom et sexe d'un ami à la page de réception.</p>
        <a class="btn" href="ReceiveURL.php?nom=MANGA&prenom=Djiby&sexe=M">
            Envoyer vers ReceiveURL.php
        </a>
    </div>

    <!-- Lien 2 : envoyer mes propres infos vers SendURL.php (cette même page) -->
    <div class="bloc-lien">
        <h2>Lien 2 : Envoyer mes propres informations à cette page</h2>
        <p>Ce lien envoie mon nom, prénom et sexe à cette même page.</p>
        <a class="btn" href="SendURL.php?nom=BOUSSO&prenom=Fallou&sexe=M">
            Envoyer vers cette page
        </a>
    </div>

    <?php
    // Vérifier si des données ont été reçues dans l'URL
    if (isset($_GET['nom']) && isset($_GET['prenom']) && isset($_GET['sexe'])) {

        $nom    = $_GET['nom'];
        $prenom = $_GET['prenom'];
        $sexe   = $_GET['sexe'];

        // Mettre le nom en majuscules
        $nom = strtoupper($nom);

        // Construire le message selon le sexe
        if ($sexe == 'M') {
            $message = "Bonjour Monsieur " . $prenom . " " . $nom;
        } elseif ($sexe == 'F') {
            $message = "Bonjour Madame " . $prenom . " " . $nom;
        } else {
            $message = "Bonjour " . $prenom . " " . $nom;
        }

        echo '<div class="message-succes">';
        echo '<strong>Données reçues sur cette page :</strong><br>';
        echo 'Nom : ' . $nom . '<br>';
        echo 'Prénom : ' . $prenom . '<br>';
        echo 'Sexe : ' . $sexe . '<br><br>';
        echo '<span class="bienvenue">' . $message . '</span>';
        echo '</div>';
    }
    ?>

    <div style="margin-top: 20px;">
        <a class="btn btn-gris" href="Accueil.php">Retour à l'accueil</a>
    </div>

</div>

</body>
</html>
