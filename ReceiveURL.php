<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réception de données par URL</title>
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
    <h1>Page de réception des données URL</h1>

    <?php
    // Vérifier si les paramètres nom, prenom et sexe existent dans l'URL
    if (isset($_GET['nom']) && isset($_GET['prenom']) && isset($_GET['sexe'])) {

        $nom    = $_GET['nom'];
        $prenom = $_GET['prenom'];
        $sexe   = $_GET['sexe'];

        // Mettre le nom en majuscules comme demandé
        $nom = strtoupper($nom);

        // Construire le message de bienvenue selon le sexe
        if ($sexe == 'M') {
            $message = "Bonjour Monsieur " . $prenom . " " . $nom;
        } elseif ($sexe == 'F') {
            $message = "Bonjour Madame " . $prenom . " " . $nom;
        } else {
            $message = "Bonjour " . $prenom . " " . $nom;
        }

        echo '<div class="message-succes">';
        echo '<strong>Informations reçues avec succès !</strong><br><br>';
        echo 'Nom : ' . $nom . '<br>';
        echo 'Prénom : ' . $prenom . '<br>';
        echo 'Sexe : ' . $sexe . '<br>';
        echo '<span class="bienvenue">' . $message . ' !</span>';
        echo '</div>';

    } else {
        // Cas où certains paramètres manquent dans l'URL
        echo '<div class="message-erreur">';
        echo '<strong>Erreur :</strong> Aucune donnée reçue ou données incomplètes.<br>';
        echo 'Veuillez utiliser le lien de la page SendURL.php.';
        echo '</div>';
    }
    ?>

    <div style="margin-top: 20px;">
        <a class="btn" href="SendURL.php">Retour à SendURL.php</a>
        <a class="btn btn-gris" href="Accueil.php">Accueil</a>
    </div>

</div>

</body>
</html>
