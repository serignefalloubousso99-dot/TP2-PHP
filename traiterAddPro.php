<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat Produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Gestion des Produits</h1>
</header>

<nav>
    <a href="Accueil.php">Accueil</a>
    <a href="inscriptionEtudiant.php">Inscription</a>
    <a href="AjouterProduit.php">Produits</a>
</nav>

<div class="page-titre">Récapitulatif du produit ajouté</div>

<div class="contenu">

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Récupérer les données du formulaire
    $libelle          = isset($_POST['libelle'])           ? trim($_POST['libelle'])          : '';
    $categorie        = isset($_POST['categorie'])         ? $_POST['categorie']              : '';
    $date_appro       = isset($_POST['date_appro'])        ? $_POST['date_appro']             : '';
    $prix             = isset($_POST['prix'])              ? $_POST['prix']                   : '';
    $email_commercial = isset($_POST['email_commercial'])  ? trim($_POST['email_commercial']) : '';
    $disponibilite    = isset($_POST['disponibilite'])     ? $_POST['disponibilite']          : '';
    $description      = isset($_POST['description'])       ? trim($_POST['description'])      : '';
    $options          = isset($_POST['options'])           ? $_POST['options']                : array();

    // Vérification des champs obligatoires
    if (empty($libelle) || empty($categorie) || empty($prix)) {
        echo '<div class="erreur-bandeau">Erreur : des champs obligatoires sont manquants. <a href="AjouterProduit.php">Retour au formulaire</a></div>';
    } else {

        echo '<div class="succes-bandeau">Produit "<strong>' . htmlspecialchars($libelle) . '</strong>" enregistré avec succès !</div>';

        // Rubrique informations générales
        echo '<div class="rubrique">';
        echo '<div class="rubrique-titre">1. Informations générales</div>';
        echo '<div class="rubrique-corps">';
        echo '<div class="info-ligne"><span class="info-cle">Libellé :</span><span class="info-val">' . htmlspecialchars($libelle) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Catégorie :</span><span class="info-val">' . htmlspecialchars($categorie) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Date d\'appro. :</span><span class="info-val">' . htmlspecialchars($date_appro) . '</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Prix unitaire :</span><span class="info-val">' . number_format($prix, 0, ',', ' ') . ' FCFA</span></div>';
        echo '<div class="info-ligne"><span class="info-cle">Email commercial :</span><span class="info-val">' . htmlspecialchars($email_commercial) . '</span></div>';

        // Badge de disponibilité
        $classe_badge = ($disponibilite == 'disponible') ? 'badge-disponible' : 'badge-rupture';
        $texte_badge  = ($disponibilite == 'disponible') ? 'Disponible' : 'Rupture de stock';
        echo '<div class="info-ligne"><span class="info-cle">Disponibilité :</span><span class="info-val"><span class="badge-dispo ' . $classe_badge . '">' . $texte_badge . '</span></span></div>';
        echo '</div></div>';

        // Rubrique options et description
        echo '<div class="rubrique">';
        echo '<div class="rubrique-titre">2. Options et description</div>';
        echo '<div class="rubrique-corps">';

        if (count($options) > 0) {
            echo '<div class="info-ligne"><span class="info-cle">Options :</span><span class="info-val">' . implode(', ', array_map('htmlspecialchars', $options)) . '</span></div>';
        } else {
            echo '<div class="info-ligne"><span class="info-cle">Options :</span><span class="info-val">Aucune option sélectionnée</span></div>';
        }

        echo '<div class="info-ligne" style="display:block; padding: 10px 0;">';
        echo '<span class="info-cle">Description :</span>';
        echo '<p style="margin-top: 6px; color: #333; line-height: 1.6;">' . nl2br(htmlspecialchars($description)) . '</p>';
        echo '</div>';
        echo '</div></div>';

        // Rubrique photos avec carousel
        $photos_chargees = array();

        if (isset($_FILES['photos'])) {
            $dossier = "MesPhotos/";
            $nb_photos = count($_FILES['photos']['name']);

            for ($i = 0; $i < $nb_photos; $i++) {
                // Vérifier que le fichier a bien été uploadé (pas d'erreur et non vide)
                if ($_FILES['photos']['error'][$i] == 0 && $_FILES['photos']['size'][$i] > 0) {
                    $extension   = pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION);
                    $nouveau_nom = "produit_" . strtolower(str_replace(' ', '_', $libelle)) . "_" . ($i + 1) . "_" . time() . "." . $extension;
                    $destination = $dossier . $nouveau_nom;

                    if (move_uploaded_file($_FILES['photos']['tmp_name'][$i], $destination)) {
                        $photos_chargees[] = $destination;
                    }
                }
            }
        }

        echo '<div class="rubrique">';
        echo '<div class="rubrique-titre">3. Photos du produit</div>';
        echo '<div class="rubrique-corps">';

        if (count($photos_chargees) > 0) {
            echo '<p style="margin-bottom: 15px; color: #555; font-size: 14px;">' . count($photos_chargees) . ' photo(s) chargée(s)</p>';

            // Carousel si plusieurs photos
            echo '<div class="carousel" id="monCarousel">';
            echo '<div class="carousel-piste" id="pistePhoots">';
            foreach ($photos_chargees as $photo) {
                echo '<img src="' . $photo . '" alt="Photo produit">';
            }
            echo '</div>';

            if (count($photos_chargees) > 1) {
                echo '<button class="carousel-btn btn-gauche" onclick="precedent()">&#10094;</button>';
                echo '<button class="carousel-btn btn-droite" onclick="suivant()">&#10095;</button>';
            }
            echo '</div>';

            // Indicateurs (points en bas du carousel)
            if (count($photos_chargees) > 1) {
                echo '<div class="carousel-indicateurs" id="indicateurs">';
                for ($i = 0; $i < count($photos_chargees); $i++) {
                    $classe = ($i == 0) ? 'actif' : '';
                    echo '<span class="' . $classe . '" onclick="allerA(' . $i . ')"></span>';
                }
                echo '</div>';
            }

        } else {
            echo '<p style="color: #888; font-style: italic;">Aucune photo chargée pour ce produit.</p>';
        }

        echo '</div></div>';
    }

} else {
    echo '<div class="erreur-bandeau">Aucune donnée reçue. <a href="AjouterProduit.php">Retour au formulaire</a></div>';
}
?>

    <div style="margin-top: 20px; text-align: center;">
        <a href="AjouterProduit.php" class="btn">Ajouter un autre produit</a>
        <a href="Accueil.php" class="btn btn-gris">Retour à l'accueil</a>
    </div>

</div>

<script>
var indexActuel = 0;

function allerA(index) {
    var piste = document.getElementById('pistePhoots');
    if (!piste) return;

    var totalPhotos = piste.children.length;
    if (index < 0) index = totalPhotos - 1;
    if (index >= totalPhotos) index = 0;

    indexActuel = index;
    piste.style.transform = 'translateX(-' + (indexActuel * 100) + '%)';

    // Mettre à jour les indicateurs
    var indicateurs = document.querySelectorAll('#indicateurs span');
    for (var i = 0; i < indicateurs.length; i++) {
        indicateurs[i].classList.remove('actif');
    }
    if (indicateurs[indexActuel]) {
        indicateurs[indexActuel].classList.add('actif');
    }
}

function suivant() {
    allerA(indexActuel + 1);
}

function precedent() {
    allerA(indexActuel - 1);
}
</script>

</body>
</html>
