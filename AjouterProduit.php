<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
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
    <a href="index.php">Connexion</a>
</nav>

<div class="page-titre">Ajouter un nouveau produit</div>

<div class="formulaire">
<form action="traiterAddPro.php" method="POST" enctype="multipart/form-data">

    <!-- Rubrique 1 : Informations générales -->
    <div class="rubrique">
        <div class="rubrique-titre">1. Informations générales</div>
        <div class="rubrique-corps">

            <div class="ligne">
                <div class="champ">
                    <label>Libellé du produit *</label>
                    <input type="text" name="libelle" placeholder="Nom du produit" required>
                </div>
                <div class="champ">
                    <label>Catégorie *</label>
                    <select name="categorie" required>
                        <option value="">-- Choisir une catégorie --</option>
                        <optgroup label="Informatique">
                            <option value="ordinateur">Ordinateur</option>
                            <option value="smartphone">Smartphone</option>
                            <option value="accessoire_info">Accessoires informatiques</option>
                        </optgroup>
                        <optgroup label="Alimentation">
                            <option value="alimentation_seche">Alimentation sèche</option>
                            <option value="boisson">Boissons</option>
                            <option value="produits_frais">Produits frais</option>
                        </optgroup>
                        <optgroup label="Vêtements">
                            <option value="homme">Vêtements Homme</option>
                            <option value="femme">Vêtements Femme</option>
                            <option value="enfant">Vêtements Enfant</option>
                        </optgroup>
                        <optgroup label="Maison">
                            <option value="electromenager">Électroménager</option>
                            <option value="meuble">Mobilier</option>
                            <option value="deco">Décoration</option>
                        </optgroup>
                    </select>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label>Date d'approvisionnement *</label>
                    <input type="date" name="date_appro" required>
                </div>
                <div class="champ">
                    <label>Prix unitaire (FCFA) *</label>
                    <input type="number" name="prix" min="0" placeholder="Ex : 15000" required>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label>Email du commercial responsable *</label>
                    <input type="email" name="email_commercial" placeholder="commercial@exemple.com" required>
                </div>
                <div class="champ">
                    <label>Disponibilité *</label>
                    <div class="champ-radio">
                        <label><input type="radio" name="disponibilite" value="disponible" checked required> Disponible</label>
                        <label><input type="radio" name="disponibilite" value="rupture"> En rupture de stock</label>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Rubrique 2 : Options et description -->
    <div class="rubrique">
        <div class="rubrique-titre">2. Options et description</div>
        <div class="rubrique-corps">

            <div class="champ" style="margin-bottom: 15px;">
                <label>Options disponibles (cochez celles qui s'appliquent)</label>
                <div class="options-cases">
                    <label><input type="checkbox" name="options[]" value="livraison"> Livraison à domicile</label>
                    <label><input type="checkbox" name="options[]" value="garantie"> Garantie constructeur</label>
                    <label><input type="checkbox" name="options[]" value="sav"> Service après-vente</label>
                    <label><input type="checkbox" name="options[]" value="retour"> Retour possible</label>
                    <label><input type="checkbox" name="options[]" value="remise"> Remise disponible</label>
                    <label><input type="checkbox" name="options[]" value="installation"> Installation incluse</label>
                </div>
            </div>

            <div class="champ">
                <label>Description du produit *</label>
                <textarea name="description" rows="5" placeholder="Décrivez le produit en détail..." required></textarea>
            </div>

        </div>
    </div>

    <!-- Rubrique 3 : Photos du produit -->
    <div class="rubrique">
        <div class="rubrique-titre">3. Photos du produit</div>
        <div class="rubrique-corps">

            <p style="font-size: 13px; color: #666; margin-bottom: 12px;">
                Vous pouvez ajouter autant de photos que vous le souhaitez.
                Cliquez sur "Ajouter une photo" pour en ajouter plusieurs.
            </p>

            <div id="zone-photos">
                <div class="bloc-photo">
                    <input type="file" name="photos[]" accept="image/jpeg, image/png, image/jpg">
                </div>
            </div>

            <button type="button" class="btn btn-vert" onclick="ajouterPhoto()">
                + Ajouter une photo
            </button>

        </div>
    </div>

    <button type="submit" class="btn-envoyer">Enregistrer le produit</button>

</form>
</div>

<script>
// Compteur pour les photos ajoutées dynamiquement
var compteurPhoto = 1;

function ajouterPhoto() {
    compteurPhoto++;
    var zone = document.getElementById('zone-photos');

    var nouveauBloc = document.createElement('div');
    nouveauBloc.classList.add('bloc-photo');
    nouveauBloc.id = 'photo-' + compteurPhoto;

    var input = document.createElement('input');
    input.type = 'file';
    input.name = 'photos[]';
    input.accept = 'image/jpeg, image/png, image/jpg';

    var btnSuppr = document.createElement('button');
    btnSuppr.type = 'button';
    btnSuppr.classList.add('btn');
    btnSuppr.classList.add('btn-rouge');
    btnSuppr.textContent = 'Supprimer';
    btnSuppr.onclick = function() {
        zone.removeChild(nouveauBloc);
    };

    nouveauBloc.appendChild(input);
    nouveauBloc.appendChild(btnSuppr);
    zone.appendChild(nouveauBloc);
}
</script>

</body>
</html>
