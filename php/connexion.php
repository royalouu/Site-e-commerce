<?php
// Connexion à la base de données via MySQLi
$host = "sql204.infinityfree.com";     
$user = "if0_39634442";      
$password = "2OOvQ0aED4";      
$database = "if0_39634442_ecommerce"; // Remplace XXX par le vrai suffixe de ta base

$connection = mysqli_connect($host, $user, $password, $database);


// Vérification de la connexion
if ($connexion) {
    // Récupération des informations d'identification
    $email = mysqli_real_escape_string($connexion, $_POST['email']);
    $motdepasse = mysqli_real_escape_string($connexion, $_POST['motdepasse']);

    // Préparer la requête SQL pour vérifier les informations d'identification
    $requete = "SELECT * FROM clients WHERE email = '$email' AND mdp = '$motdepasse'";
    $resultatRequete = mysqli_query($connexion, $requete);

    // Vérifier si la requête a retourné des résultats
    if ($resultatRequete && mysqli_num_rows($resultatRequete) > 0) {
        // Connexion réussie, démarrer la session
        session_start();
        $_SESSION['email'] = $email; // Stocker l'email dans la session

        // Rediriger vers une page d'accueil ou un tableau de bord
        header("Location: ../index.php");
        exit();
    } else {
        // Informations d'identification invalides
        echo "Email ou mot de passe incorrect.";
    }
} else {
    // Affichage d'un message en cas d'échec de la connexion
    echo "Échec de la connexion à la base de données : " . mysqli_connect_error();
}

// Fermeture de la connexion à la base de données
mysqli_close($connexion);
?>
