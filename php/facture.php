<?php
session_start();

// Paramètres de connexion à la BDD (à adapter)
$host = 'localhost';
$dbname = 'cvgmfvga_site_e_commerce';
$user = 'cvgmfvga_commerce';
$pass = 'Sio2LesGoat';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (Exception $e) {
    die('Erreur BDD : ' . $e->getMessage());
}

// Récupérer numéro de commande
if (empty($_GET['commandes'])) {
    die('Numéro de commande manquant');
}

$commandeNum = intval($_GET['commandes']);

// 1. Récupérer infos commande, y compris email_client
$stmtCmd = $pdo->prepare("SELECT * FROM commandes WHERE CommandeNum = ?");
$stmtCmd->execute([$commandeNum]);
$commande = $stmtCmd->fetch(PDO::FETCH_ASSOC);
if (!$commande) {
    die('Commande introuvable');
}

// 2. Récupérer client lié à la commande via email_client
$emailClient = $commande['email_client'] ?? null;
if (!$emailClient) {
    die('Client non identifié pour cette commande');
}

$stmtClient = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
$stmtClient->execute([$emailClient]);
$client = $stmtClient->fetch(PDO::FETCH_ASSOC);
if (!$client) {
    die('Client introuvable');
}

// 3. Récupérer les articles de la commande, avec la quantité
$stmtArticles = $pdo->prepare("
    SELECT a.nomArticle, a.prixArticle, ca.quantite
    FROM commande_article ca
    JOIN articles a ON ca.IdArticle = a.IdArticle
    WHERE ca.CommandeNum = ?
");
$stmtArticles->execute([$commandeNum]);
$articles = $stmtArticles->fetchAll(PDO::FETCH_ASSOC);

if (empty($articles)) {
    die('Aucun article pour cette commande');
}

// Construire le contenu TXT
$content = "Facture - Bon de commande\n\n";
$content .= "Numéro de commande : " . $commande['CommandeNum'] . "\n";
$content .= "Client : " . $client['prenom'] . " " . $client['nom'] . "\n";
$content .= "Date : " . date('d/m/Y', strtotime($commande['CommandeDate'])) . "\n\n";

$content .= "Articles :\n";
$total = 0;
foreach ($articles as $item) {
    $ligneTotal = $item['prixArticle'] * $item['quantite'];
    $content .= "{$item['nomArticle']} | Qté: {$item['quantite']} | Prix unitaire: {$item['prixArticle']} € | Total: {$ligneTotal} €\n";
    $total += $ligneTotal;
}
$content .= "\nTotal commande : $total €\n";

// Forcer le téléchargement du fichier texte
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="facture_' . $commande['CommandeNum'] . '.txt"');
header('Content-Length: ' . strlen($content));

echo $content;
exit;
