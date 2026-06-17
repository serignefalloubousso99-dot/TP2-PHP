<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Université Cheikh Anta Diop de Dakar</h1>
</header>

<nav>
    <a href="Accueil.php">Accueil</a>
    <a href="inscriptionEtudiant.php">Inscription</a>
    <a href="AjouterProduit.php">Produits</a>
</nav>

<div class="page-titre">Récapitulatif de l'inscription</div>

<div class="contenu">

<?php
// Vérifier que le formulaire a bien été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Récupérer toutes les données du formulaire
    $nom              = isset($_POST['nom'])            ? trim($_POST['nom'])            : '';
    $prenom           = isset($_POST['prenom'])         ? trim($_POST['prenom'])         : '';
    $sexe             = isset($_POST['sexe'])           ? $_POST['sexe']                 : '';
    $date_naissance   = isset($_POST['date_naissance']) ? $_POST['date_naissance']       : '';
    $lieu_naissance   = isset($_POST['lieu_naissance']) ? trim($_POST['lieu_naissance']) : '';
    $nationalite      = isset($_POST['nationalite'])    ? trim($_POST['nationalite'])    : '';
    $situation        = isset($_POST['situation'])      ? $_POST['situation']            : '';
    $num_cni          = isset($_POST['num_cni'])        ? trim($_POST['num_cni'])        : '';
    $adresse          = isset($_POST['adresse'])        ? trim($_POST['adresse'])        : '';
    $ville            = isset($_POST['ville'])          ? trim($_POST['ville'])          : '';
    $telephone        = isset($_POST['telephone'])      ? trim($_POST['telephone'])      : '';
    $email            = isset($_POST['email'])          ? trim($_POST['email'])          : '';
    $boursier         = isset($_POST['boursier'])       ? $_POST['boursier']             : 'non';
    $campus           = isset($_POST['campus'])         ? $_POST['campus']               : 'non';
    $serie_bac        = isset($_POST['serie_bac'])      ? $_POST['serie_bac']            : '';
    $annee_bac        = isset($_POST['annee_bac'])      ? $_POST['annee_bac']            : '';
    $mention_bac      = isset($_POST['mention_bac'])    ? $_POST['mention_bac']          : '';
    $ufr              = isset($_POST['ufr'])            ? $_POST['ufr']                  : '';
    $etudes_sup       = isset($_POST['etudes_sup'])     ? $_POST['etudes_sup']           : 'non';
    $dernier_diplome  = isset($_POST['dernier_diplome'])? trim($_POST['dernier_diplome']): '';

    // Vérifier que les champs obligatoires ne sont pas vides
    if (empty($nom) || empty($prenom) || empty($sexe)) {
        echo '<div class="erreur-bandeau">Erreur : des champs obligatoires sont manquants. <a href="inscriptionEtudiant.php">Retour au formulaire</a></div>';
    } else {

        // Gestion de l'upload de la photo
        $photo_nom_affiche = "Aucune photo chargée";
        $photo_chemin      = "";
        $upload_ok         = false;

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {

            $dossier_photos = "MesPhotos/";
            $extension      = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);

            // Renommer la photo avec nom_prenom_timestamp
            $nouveau_nom = strtolower($nom) . "_" . strtolower($prenom) . "_" . time() . "." . $extension;
            $destination = $dossier_photos . $nouveau_nom;

            // Déplacer la photo dans le dossier MesPhotos
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
                $photo_nom_affiche = $nouveau_nom;
                $photo_chemin      = $destination;
                $upload_ok         = true;
            } else {
                $photo_nom_affiche = "Erreur lors du téléchargement";
            }
        }

        // Afficher le message de succès
        echo '<div class="succes-bandeau">Inscription enregistrée avec succès ! Bienvenue ' . htmlspecialchars($prenom) . ' ' . strtoupper($nom) . '</div>';

        // Afficher la photo si elle a été chargée
        if ($upload_ok) {
            echo '<div class="rubrique">';
            echo '<div class="rubrique-titre">Photo d\'identité</div>';
            echo '<div class="photo-cadre">';
            echo '<img src="' . $photo_chemin . '" alt="Photo de ' . htmlspecialchars($prenom) . '">';
            echo '<p style="margin-top:8px; color:#555; font-size:13px;">Fichier : ' . $photo_nom_affiche . '</p>';
            echo '</div></div>';
        }

        // Rubrique informations personnelles
        echo '<div class="rubrique">';
        echo '<div class="rubrique-titre">1. Informations personnelles</div>';
        echo '<div class="rubrique-corps">';
        echo '<div class="info-ligne"><span class="info-cle">Nom :</span><span class="info-val">' . strtoupper(htmlspecialchars($nom)) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Prénom(s) :</span><span class="info-val">' . htmlspecialchars($prenom) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Sexe :</span><span class="info-val">' . ($sexe == 'M' ? 'Masculin' : 'Féminin') . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Date de naissance :</span><span class="info-val">' . htmlspecialchars($date_naissance) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Lieu de naissance :</span><span class="info-val">' . htmlspecialchars($lieu_naissance) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Nationalité :</span><span class="info-val">' . htmlspecialchars($nationalite) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Situation matrimoniale :</span><span class="info-val">' . htmlspecialchars($situation) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">N° CNI / Passeport :</span><span class="info-val">' . htmlspecialchars($num_cni) . '</span></div>';
        echo '</div></div>';

        // Rubrique coordonnées
        echo '<div class="rubrique">';
        echo '<div class="rubrique-titre">2. Coordonnées</div>';
        echo '<div class="rubrique-corps">';
        echo '<div class="info-ligne"><span class="info-cle">Adresse :</span><span class="info-val">' . htmlspecialchars($adresse) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Ville :</span><span class="info-val">' . htmlspecialchars($ville) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Téléphone :</span><span class="info-val">' . htmlspecialchars($telephone) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Email :</span><span class="info-val">' . htmlspecialchars($email) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Boursier :</span><span class="info-val">' . ucfirst($boursier) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Résidence campus :</span><span class="info-val">' . ucfirst($campus) . '</span></div>';
        echo '</div></div>';

        // Rubrique académique
        echo '<div class="rubrique">';
        echo '<div class="rubrique-titre">3. Informations académiques</div>';
        echo '<div class="rubrique-corps">';
        echo '<div class="info-ligne"><span class="info-cle">Série Bac :</span><span class="info-val">' . htmlspecialchars($serie_bac) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Année Bac :</span><span class="info-val">' . htmlspecialchars($annee_bac) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Mention Bac :</span><span class="info-val">' . htmlspecialchars($mention_bac) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">UFR souhaitée :</span><span class="info-val">' . htmlspecialchars($ufr) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Études supérieures antérieures :</span><span class="info-val">' . ucfirst($etudes_sup) . '</span></div>';
        if (!empty($dernier_diplome)) {
            echo '<div class="info-ligne"><span class="info-cle">Dernier diplôme :</span><span class="info-val">' . htmlspecialchars($dernier_diplome) . '</span></div>';
        }
        echo '</div></div>';

    }

} else {
    // Accès direct sans soumettre le formulaire
    echo '<div class="erreur-bandeau">Aucune donnée reçue. <a href="inscriptionEtudiant.php">Retour au formulaire</a></div>';
}
?>

    <div style="margin-top: 20px; text-align: center;">
        <a href="inscriptionEtudiant.php" class="btn">Nouvelle inscription</a>
        <a href="Accueil.php" class="btn btn-gris">Retour à l'accueil</a>
    </div>

</div>

</body>
</html>
