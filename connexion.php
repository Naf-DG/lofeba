<?php
// adresse du serveur MySQL (ici, ton propre ordinateur)
$hote = "localhost";
// nom de la base de données
$base = "lofeba";
// utilisateur MySQL (par défaut "root" avec XAMPP)
$utilisateur = "root";
// mot de passe MySQL (vide par défaut avec XAMPP)
$motdepasse = "";

// try : on essaie de se connecter, si ça échoue on passe dans catch
try {
    // crée la connexion avec PDO en précisant l'encodage UTF-8
    $pdo = new PDO("mysql:host=$hote;dbname=$base;charset=utf8mb4", $utilisateur, $motdepasse);
    // demande à PDO de signaler les erreurs SQL sous forme d'exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// si la connexion échoue, l'erreur est rangée dans $e
} catch (PDOException $e) {
    // arrête le script et affiche le message d'erreur
    die("Erreur de connexion : " . $e->getMessage());
}

// démarre la session (sert à garder le panier d'une page à l'autre)
session_start();

// si le panier n'existe pas encore dans la session
if (!isset($_SESSION["panier"])) {
    // on le crée vide (tableau : id du produit => quantité)
    $_SESSION["panier"] = [];
}

// montant d'achat à partir duquel la livraison est offerte
const SEUIL_LIVRAISON = 50;
// prix de la livraison quand on est en dessous de ce montant
const FRAIS_LIVRAISON = 4.99;

// fonction qui transforme un nombre en prix affichable (ex : 15.5 => "15,50 €")
function prix($montant) {
    // 2 décimales, virgule comme séparateur, espace pour les milliers
    return number_format($montant, 2, ",", " ") . " €";
}

// fonction qui calcule tout le contenu du panier (utilisée par panier.php et commande.php)
function contenuPanier($pdo) {
    // tableau des lignes à afficher
    $lignes = [];
    // somme des articles, commence à 0
    $sousTotal = 0;
    // prépare la requête qui cherche un produit par son id
    $requete = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    // parcourt le panier : $id = numéro du produit, $quantite = combien
    foreach ($_SESSION["panier"] as $id => $quantite) {
        // exécute la requête en remplaçant le ? par $id
        $requete->execute([$id]);
        // récupère le produit trouvé
        $produit = $requete->fetch();
        // si le produit existe bien dans la base
        if ($produit) {
            // prix de la ligne = prix × quantité
            $montant = $produit["prix"] * $quantite;
            // ajoute ce montant au sous-total
            $sousTotal += $montant;
            // range la ligne dans le tableau
            $lignes[] = ["produit" => $produit, "quantite" => $quantite, "montant" => $montant];
        }
    }
    // livraison gratuite si le panier est vide ou si on dépasse le seuil, sinon payante
    $livraison = ($sousTotal == 0 || $sousTotal >= SEUIL_LIVRAISON) ? 0 : FRAIS_LIVRAISON;
    // renvoie toutes les informations dans un tableau
    return ["lignes" => $lignes, "sousTotal" => $sousTotal, "livraison" => $livraison, "total" => $sousTotal + $livraison];
}

// fonction qui affiche le bandeau promo et le menu ; on l'appelle dans chaque page
function afficherMenu() {
    // compte le nombre total d'articles dans le panier
    $nb = array_sum($_SESSION["panier"]);
    // récupère le nom du fichier de la page actuelle (ex : "panier.php")
    $page = basename($_SERVER["PHP_SELF"]);
    // on ferme PHP pour écrire le HTML du menu
    ?>
    <!-- bandeau promotionnel tout en haut du site -->
    <div class="bandeau">🚚 Livraison offerte dès <?= SEUIL_LIVRAISON ?> € d'achat &nbsp;•&nbsp; 🔒 Paiement sécurisé</div>
    <!-- en-tête du site, identique sur toutes les pages -->
    <header>
        <!-- logo texte de la boutique, cliquable vers l'accueil -->
        <h1><a href="index.php">LOFEBA</a></h1>
        <!-- barre de navigation -->
        <nav>
            <!-- lien Accueil ; la classe "actif" s'ajoute si on est sur cette page -->
            <a href="index.php" class="<?= $page === "index.php" ? "actif" : "" ?>">Accueil</a>
            <!-- lien Panier avec le nombre d'articles dans une pastille -->
            <a href="panier.php" class="<?= $page === "panier.php" ? "actif" : "" ?>">Panier <span class="pastille"><?= $nb ?></span></a>
            <!-- lien Commander -->
            <a href="commande.php" class="<?= $page === "commande.php" ? "actif" : "" ?>">Commander</a>
        </nav>
    </header>
    <?php
    // fin de la fonction afficherMenu
}

// fonction qui affiche le pied de page ; on l'appelle en bas de chaque page
function afficherPied() {
    // on ferme PHP pour écrire le HTML du pied de page
    ?>
    <!-- pied de page -->
    <footer>
        <!-- rangée des arguments de confiance -->
        <div class="atouts">
            <!-- atout 1 -->
            <div>🚚<strong>Livraison rapide</strong>Offerte dès <?= SEUIL_LIVRAISON ?> €</div>
            <!-- atout 2 -->
            <div>🔒<strong>Paiement sécurisé</strong>Carte, PayPal ou à la livraison</div>
            <!-- atout 3 -->
            <div>↩️<strong>Retours faciles</strong>30 jours pour changer d'avis</div>
            <!-- atout 4 -->
            <div>💬<strong>Service client</strong>À votre écoute 6j/7</div>
        </div>
        <!-- mention de bas de page -->
        <p class="mention">© <?= date("Y") ?> LOFEBA — Mohamed KOUROUMA L3 Informatique</p>
    </footer>
    <?php
    // fin de la fonction afficherPied
}
