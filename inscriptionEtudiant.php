<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Étudiant - UCAD</title>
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
    <a href="index.php">Connexion</a>
</nav>

<div class="page-titre">Formulaire d'inscription étudiant</div>

<div class="formulaire">
<form action="traiterInscription.php" method="POST" enctype="multipart/form-data">

    <!-- Rubrique 1 : Informations personnelles -->
    <div class="rubrique">
        <div class="rubrique-titre">1. Informations personnelles</div>
        <div class="rubrique-corps">

            <div class="ligne">
                <div class="champ">
                    <label>Nom *</label>
                    <input type="text" name="nom" placeholder="Votre nom de famille" required>
                </div>
                <div class="champ">
                    <label>Prénom(s) *</label>
                    <input type="text" name="prenom" placeholder="Votre ou vos prénoms" required>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label>Sexe *</label>
                    <div class="champ-radio">
                        <label><input type="radio" name="sexe" value="M" required> Masculin</label>
                        <label><input type="radio" name="sexe" value="F"> Féminin</label>
                    </div>
                </div>
                <div class="champ">
                    <label>Date de naissance *</label>
                    <input type="date" name="date_naissance" required>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label>Lieu de naissance *</label>
                    <input type="text" name="lieu_naissance" placeholder="Ville, Pays" required>
                </div>
                <div class="champ">
                    <label>Nationalité *</label>
                    <input type="text" name="nationalite" placeholder="Ex : Sénégalaise" required>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label>Situation matrimoniale</label>
                    <select name="situation">
                        <option value="">-- Choisir --</option>
                        <option value="celibataire">Célibataire</option>
                        <option value="marie">Marié(e)</option>
                        <option value="divorce">Divorcé(e)</option>
                        <option value="veuf">Veuf/Veuve</option>
                    </select>
                </div>
                <div class="champ">
                    <label>Numéro CNI / Passeport</label>
                    <input type="text" name="num_cni" placeholder="Ex : 1 2345678 9">
                </div>
            </div>

        </div>
    </div>

    <!-- Rubrique 2 : Coordonnées -->
    <div class="rubrique">
        <div class="rubrique-titre">2. Coordonnées</div>
        <div class="rubrique-corps">

            <div class="ligne">
                <div class="champ">
                    <label>Adresse *</label>
                    <input type="text" name="adresse" placeholder="Numéro, rue, quartier" required>
                </div>
                <div class="champ">
                    <label>Ville *</label>
                    <input type="text" name="ville" placeholder="Votre ville" required>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label>Téléphone *</label>
                    <input type="tel" name="telephone" placeholder="Ex : 77 123 45 67" required>
                    <span class="indication">Format : 77 XXX XX XX (Sénégal)</span>
                </div>
                <div class="champ">
                    <label>Email *</label>
                    <input type="email" name="email" placeholder="exemple@email.com" required>
                    <span class="indication">Entrez une adresse email valide</span>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label>Êtes-vous boursier ?</label>
                    <div class="champ-radio">
                        <label><input type="radio" name="boursier" value="oui"> Oui</label>
                        <label><input type="radio" name="boursier" value="non" checked> Non</label>
                    </div>
                </div>
                <div class="champ">
                    <label>Résidez-vous au campus ?</label>
                    <div class="champ-radio">
                        <label><input type="radio" name="campus" value="oui"> Oui</label>
                        <label><input type="radio" name="campus" value="non" checked> Non</label>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Rubrique 3 : Informations académiques -->
    <div class="rubrique">
        <div class="rubrique-titre">3. Informations académiques</div>
        <div class="rubrique-corps">

            <div class="ligne">
                <div class="champ">
                    <label>Série du Baccalauréat *</label>
                    <select name="serie_bac" required>
                        <option value="">-- Choisir une série --</option>
                        <option value="S1">S1 - Sciences et Mathématiques</option>
                        <option value="S2">S2 - Sciences Expérimentales</option>
                        <option value="L1">L1 - Lettres et Sciences Humaines (arabe)</option>
                        <option value="L2">L2 - Lettres (philosophie)</option>
                        <option value="G">G - Sciences Économiques</option>
                        <option value="T">T - Technique</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="champ">
                    <label>Année d'obtention du Bac *</label>
                    <input type="number" name="annee_bac" min="1990" max="2030" placeholder="Ex : 2023" required>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label>Mention au Bac</label>
                    <select name="mention_bac">
                        <option value="">-- Choisir --</option>
                        <option value="passable">Passable</option>
                        <option value="assez_bien">Assez Bien</option>
                        <option value="bien">Bien</option>
                        <option value="tres_bien">Très Bien</option>
                    </select>
                </div>
                <div class="champ">
                    <label>UFR / Faculté souhaitée *</label>
                    <select name="ufr" required>
                        <option value="">-- Choisir une UFR --</option>
                        <option value="FST">FST - Sciences et Technologies</option>
                        <option value="FASEG">FASEG - Sciences Économiques et Gestion</option>
                        <option value="FSJP">FSJP - Sciences Juridiques et Politiques</option>
                        <option value="FLSH">FLSH - Lettres et Sciences Humaines</option>
                        <option value="FMPO">FMPO - Médecine, Pharmacie, Odontologie</option>
                        <option value="ESP">ESP - École Supérieure Polytechnique</option>
                    </select>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label>Avez-vous déjà fait des études supérieures ?</label>
                    <div class="champ-radio">
                        <label><input type="radio" name="etudes_sup" value="oui"> Oui</label>
                        <label><input type="radio" name="etudes_sup" value="non" checked> Non</label>
                    </div>
                </div>
                <div class="champ">
                    <label>Si oui, dernier diplôme obtenu</label>
                    <input type="text" name="dernier_diplome" placeholder="Ex : Licence, BTS...">
                </div>
            </div>

        </div>
    </div>

    <!-- Rubrique 4 : Photo d'identité -->
    <div class="rubrique">
        <div class="rubrique-titre">4. Photo d'identité</div>
        <div class="rubrique-corps">
            <div class="champ-photo">
                <label>Charger votre photo d'identité *</label>
                <input type="file" name="photo" accept="image/jpeg, image/png, image/jpg" required>
                <span class="indication" style="display:block; margin-top:5px; font-size:12px; color:#888;">
                    Formats acceptés : JPG, JPEG, PNG. Taille maximale recommandée : 2 Mo.
                </span>
            </div>
        </div>
    </div>

    <button type="submit" class="btn-envoyer">Valider l'inscription</button>

</form>
</div>

</body>
</html>
