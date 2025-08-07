<?php
session_start();

// Gérer la suppression d'un article du panier
if (isset($_POST['supprimer'])) {
    $idASupprimer = $_POST['supprimer'];
    foreach ($_SESSION['panier'] as $index => $item) {
        if ($item['id'] == $idASupprimer) {
            unset($_SESSION['panier'][$index]);
            break;
        }
    }
    // Réindexer le tableau
    $_SESSION['panier'] = array_values($_SESSION['panier']);
}

// Gérer la mise à jour des quantités
if (isset($_POST['mettre_a_jour'])) {
    $idAMettreAJour = $_POST['mettre_a_jour'];
    $nouvelleQuantite = $_POST['quantite_' . $idAMettreAJour];
    foreach ($_SESSION['panier'] as &$item) {
        if ($item['id'] == $idAMettreAJour) {
            $item['quantite'] = (int)$nouvelleQuantite;
            break;
        }
    }
    unset($item); // bonne pratique après un foreach avec référence
}

// Gérer la réinitialisation du panier
if (isset($_POST['reset_panier'])) {
    unset($_SESSION['panier']);
}


// Connexion à la base de données via MySQLi
$host = "localhost"; // Remplace par ton hôte MySQL
$user = "cvgmfvga_commerce";      // Remplace par ton nom d'utilisateur MySQL
$password = "Sio2LesGoat";      // Remplace par ton mot de passe MySQL
$database = "cvgmfvga_site_e_commerce"; // Remplace par le nom de ta base de données

// Vérifier si l'utilisateur est connecté
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email']; // Récupérer l'email de l'utilisateur connecté

    // Connexion à la base de données pour récupérer la photo de profil de l'utilisateur
    $connection = mysqli_connect($host, $user, $password, $database);
    if (!$connection) {
        die("Erreur de connexion : " . mysqli_connect_error());
    }

    $query = "SELECT photo_profil FROM clients WHERE email = '$email'";
    $result = mysqli_query($connection, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $photo_profil = $row['photo_profil'] ?? 'default-avatar.png'; // Photo par défaut si aucune
    } else {
        $photo_profil = 'default-avatar.png'; // Photo par défaut en cas d'erreur
    }
    mysqli_close($connection); // Fermer la connexion
} else {
    $email = null; // L'utilisateur n'est pas connecté
    $photo_profil = 'default-avatar.png'; // Photo par défaut si pas connecté
    
}
// Vérifier si l'utilisateur a demandé à se déconnecter
if (isset($_GET['logout'])) {
    session_destroy(); // Détruire la session
    header("Location: panier.php"); // Rediriger vers la page de connexion
    exit();
}

echo "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <title>Panier</title>
    <link rel=\"stylesheet\" href=\"../style/style.css\">
    <link rel=\"icon\" href=\"../img/logo.png\" type=\"image/x-icon\">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
     <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }
        body {
            min-height: 100vh;
        }
        
        
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #444;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            background: #fff;
        }
        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #404135;
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tbody tr:hover {
            background-color: #e3e3d8;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        img {
            border-radius: 8px;
            object-fit: cover;
        }
        input[type=number] {
            width: 60px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
        }
        button {
            background-color: #404135;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-left: 5px;
        }
        button:hover {
            background-color: #5a5a38;
        }
        
        footer {
            margin-top: auto;
            background-color: #404135;
            padding: 10px;
            text-align: center;
            font-size: 14px;
        }
        
        /* Responsive */
        @media(max-width: 700px) {
            th, td {
                padding: 10px 8px;
                font-size: 14px;
            }
            input[type=number] {
                width: 50px;
                padding: 4px;
            }
            button {
                padding: 6px 10px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<nav class=\"navbar\">
    <a href=\"../index.php\"><img src=\"../img/logo.png\" alt=\"logo\"></a>
    <h1>Céramique</h1>
    <div class=\"navright\">
        <a href=\"panier.php\"><img src=\"../img/shopping-cart.svg\" alt=\"panier\"></a>";

if ($email) {
    // Afficher la photo de profil si connecté
    echo "<a href=\"panier.php?logout=true\" style=\"display: flex; align-items: center; gap: 10px;\">";
    echo "<img src=\"../uploads/$photo_profil\" alt=\"Photo de profil\" width=\"40\" height=\"40\" style=\"border-radius: 50%;\">";
    echo "<span>" . htmlspecialchars($email) . "</span>";
    echo "</a>";
} else {
    // Liens inscription/connexion
    echo "<a href=\"../html/inscription.html\">Inscription</a>
          <a href=\"../html/connexion.html\">Connexion</a>";
}

echo "</div>
</nav>
<h2>Contenu du panier</h2>";

echo "<form method='post'>
        <table border='1'>
            <tr>
                <th>IdArticle</th>
                <th>Photo</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Supprimer</th>
            </tr>";

if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
    // Connexion unique avant la boucle pour optimiser
    $connection = mysqli_connect($host, $user, $password, $database);
    if (!$connection) {
        die("Erreur de connexion : " . mysqli_connect_error());
    }

    foreach ($_SESSION['panier'] as $item) {
        $articleId = $item['id'];

        $query = "SELECT * FROM articles WHERE idArticle = $articleId";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            die("Échec de la requête : " . mysqli_error($connection));
        }

        $row = mysqli_fetch_assoc($result);

        echo "<tr>
                <td>" . $row['IdArticle'] . "</td>
                <td><img src='../img/imageproduit/{$row['imageUrlArticle']}' alt='image produit' width='100' height='100'></td>
                <td>" . htmlspecialchars($row['nomArticle']) . "</td>
                <td>" . number_format($row['prixArticle'], 2, ',', ' ') . " &#8364;</td>
                <td>
                    <input type='number' name='quantite_$articleId' value='" . intval($item['quantite']) . "' min='1' max='" . intval($row['quantiteStockArticle']) . "'>
                    <button type='submit' name='mettre_a_jour' value='$articleId'>Mettre à jour</button>
                </td>
                <td><button type='submit' name='supprimer' value='$articleId'>Supprimer</button></td>
            </tr>";
    }

    mysqli_close($connection);
} else {
    echo "<tr><td colspan='6'>Le panier est vide</td></tr>";
}

echo "<tr>
        <td colspan='3'>
            <a href='facture.php?commandes=" . urlencode($commandeNum) . "' download='facture_" . htmlspecialchars($commandeNum) . ".txt' style='display:inline-block; padding:10px 15px; background:#28a745; color:white; text-decoration:none; border-radius:5px;'>
                Télécharger le bon de commande
            </a>
        </td>
        <td colspan='3'>
            <button type='submit' name='reset_panier'>Vider le panier</button>
        </td>
      </tr>";




      


echo "
<footer>
    <a class=\"contact\" href=\"..\html\contact.html\">Contact</a>
    <a class=\"apropos\" href=\"..\html\aProrpos.html\">À propos</a>
</footer>
</body>
</html>";
?>
