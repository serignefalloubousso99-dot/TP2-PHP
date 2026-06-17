<?php
// Vérifier que le formulaire a bien été soumis en POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $login = $_POST['login'];
    $mdp   = $_POST['mdp'];

    // Identifiants corrects définis ici
    $login_correct = "Iraida";
    $mdp_correct   = "Samba";

    // Comparer avec les valeurs saisies par l'utilisateur
    if ($login == $login_correct && $mdp == $mdp_correct) {
        // Succès : rediriger vers la page d'accueil
        header("Location:Accueil.php");
        exit();
    } else {
        // Échec : retourner à la page de connexion avec un message d'erreur
        header("Location:index.php?erreur=1");
        exit();
    }

} else {
    // Si quelqu'un accède directement à cette page sans passer par le formulaire
    header("Location:index.php");
    exit();
}
?>
