<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../html/connexion.html');
    exit();
}

// Connexion à la base de données via MySQLi
$host = "sql204.infinityfree.com";     
$user = "if0_39634442";      
$password = "2OOvQ0aED4";      
$database = "if0_39634442_ecommerce"; // Remplace XXX par le vrai suffixe de ta base

$connection = mysqli_connect($host, $user, $password, $database);

if (!$connection) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

if (!isset($_GET['id'])) {
    die("Article non spécifié");
}
$idArticle = (int)$_GET['id'];
$email = $_SESSION['email'];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = (int)($_POST['note'] ?? 0);
    $commentaire = mysqli_real_escape_string($conn, $_POST['commentaire'] ?? '');

    if ($note >= 1 && $note <= 5) {
        $sql = "INSERT INTO avis (id_article, email, note, commentaire, date_avis) 
                VALUES ($idArticle, '$email', $note, '$commentaire', NOW())
                ON DUPLICATE KEY UPDATE note = $note, commentaire = '$commentaire', date_avis = NOW()";
        mysqli_query($conn, $sql);

        header("Location: articles.php");  // redirection vers la page article précise
        exit();
    } else {
        $error = "Note invalide.";
    }
}

// Récupérer la note existante si elle existe
$sql = "SELECT note, commentaire FROM avis WHERE id_article = $idArticle AND email = '$email'";
$result = mysqli_query($conn, $sql);
$avis = mysqli_fetch_assoc($result);

$sql_avis = "SELECT email, note, commentaire, date_avis FROM avis WHERE id_article = $idArticle ORDER BY date_avis DESC";
$result_avis = mysqli_query($conn, $sql_avis);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Laisser un avis</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="icon" href="../img/logo.png" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
       html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            background-image: url('../img/hub-1985520_960_720.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-position: center;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .page-container {
            flex: 1 0 auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            text-align: center;
        }

        table {
            display: flex;
            justify-content: center;
            padding: 10vh;
            margin: 0;
        }

        th,
        td {
            border: 1px solid rgb(160 160 160);
            padding: 8px 10px;
        }

        th[scope='col'] {
            background-color: #505050;
            color: #fff;
        }

        th[scope='row'] {
            background-color: #d6ecd4;
        }

        td {
            text-align: center;
        }

        table {
            border-collapse: collapse;
            border: 2px solid rgb(140 140 140);
            font-family: sans-serif;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        caption {
            caption-side: bottom;
            padding: 10px;
        }

        h2 {
            margin-bottom: 20px;
            color: white;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
        }

        form {
            background-color: rgba(255 255 255 / 0.85);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgb(0 0 0 / 0.3);
            max-width: 400px;
            width: 100%;
        }

        label {
            font-weight: 600;
            display: block;
            margin: 10px 0 5px 0;
            text-align: left;
        }

        textarea {
            width: 100%;
            resize: vertical;
            font-family: sans-serif;
            font-size: 1rem;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button {
            border: none;
            color: #fff;
            background-image: linear-gradient(228deg, #97B3AD, #CC8E6C);
            border-radius: 20px;
            background-size: 100% auto;
            font-family: inherit;
            font-size: 17px;
            padding: 0.6em 1.5em;
            margin-top: 15px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-position: right center;
            background-size: 200% auto;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 #97B3AD;
            }

            70% {
                box-shadow: 0 0 0 10px rgb(218 103 68 / 0%);
            }

            100% {
                box-shadow: 0 0 0 0 rgb(218 103 68 / 0%);
            }
        }

        a.back-link {
            display: inline-block;
            margin: 15px 0;
            color: white;
            text-decoration: underline;
            cursor: pointer;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
        }

        h3 {
            margin-top: 40px;
            color: white;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
        }

        /* Styles pour les avis */
        .avis-item {
            background-color: rgba(255 255 255 / 0.85);
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            text-align: left;
        }

        .avis-item b {
            color: #333;
        }

        .avis-item small {
            color: #666;
        }

        /* Nouveau style pour les étoiles en row-reverse */
        .stars {
            display: flex;
            flex-direction: row-reverse; /* Pour que l'ordre inverse soit naturel */
            justify-content: center;
            gap: 5px;
            margin-bottom: 15px;
        }

        .stars input[type="radio"] {
            display: none;
        }

        .stars label {
            font-size: 2rem;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s ease;
            user-select: none;
        }

        .stars label:hover,
        .stars label:hover ~ label {
            color: #ffcc00;
        }

        .stars input[type="radio"]:checked ~ label {
            color: #ccc;
        }

        .stars input[type="radio"]:checked + label,
        .stars input[type="radio"]:checked + label ~ label {
            color: #ff9900;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <a href="../index.php"><img src="../img/logo.png" alt="logo"></a>
        <h1>Céramique</h1>
        <div class="navright">
            <a href="panier.php"><img src="../img/shopping-cart.svg" alt="panier"></a>
            <?php if ($email): ?>
                <?php if (isset($_SESSION['photo_profil']) && !empty($_SESSION['photo_profil'])): ?>
                    <a href="index.php?logout=true" style="display: flex; align-items: center; gap: 10px;">
                        <img src="../uploads/<?= htmlspecialchars($_SESSION['photo_profil']) ?>" alt="Photo de profil" width="40" height="40" style="border-radius: 50%;">
                        <span><?= htmlspecialchars($email) ?></span>
                    </a>
                <?php else: ?>
                    <a href="index.php?logout=true" style="display: flex; align-items: center; gap: 10px;">
                        <img src="../uploads/default-avatar.png" alt="Photo de profil par défaut" width="40" height="40" style="border-radius: 50%;">
                        <span><?= htmlspecialchars($email) ?></span>
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <a href="../html/inscription.html">Inscription</a>
                <a href="../html/connexion.html">Connexion</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="page-container">
        <h2>Laisser un avis pour l'article #<?= $idArticle ?></h2>

        <?php if (isset($error)): ?>
            <p style="color:red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <label>Note (1 à 5 étoiles):</label>
            <div class="stars">
                <?php for ($i = 5; $i >= 1; $i--):
                    $checked = ($avis && $avis['note'] == $i) ? "checked" : "";
                ?>
                    <input type="radio" id="star<?= $i ?>" name="note" value="<?= $i ?>" <?= $checked ?>>
                    <label for="star<?= $i ?>" title="<?= $i ?> étoiles">★</label>
                <?php endfor; ?>
            </div>

            <label for="commentaire">Commentaire :</label>
            <textarea id="commentaire" name="commentaire" rows="4" maxlength="500" placeholder="Votre commentaire ici..."><?= $avis['commentaire'] ?? '' ?></textarea>

            <button type="submit">Envoyer</button>
        </form>

        <h3>Avis déjà déposés :</h3>
        <?php if (mysqli_num_rows($result_avis) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result_avis)): ?>
                <div class="avis-item">
                    <b><?= htmlspecialchars($row['email']) ?></b>
                    <span> - Note : <?= intval($row['note']) ?> ★</span><br>
                    <small><?= htmlspecialchars($row['date_avis']) ?></small>
                    <p><?= nl2br(htmlspecialchars($row['commentaire'])) ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Aucun avis pour cet article.</p>
        <?php endif; ?>
    </div>
</body>
<footer>
    <a class="contact" href="../html/contact.html">Contact</a>
    <a class="apropos" href="../html/aProrpos.html">À propos</a>
</footer>
</html>

<?php
mysqli_close($conn);


?>
