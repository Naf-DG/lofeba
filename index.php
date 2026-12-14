<?php
// inclut la connexion, la session et les fonctions
require "connexion.php";

// si l'URL contient ?ajouter=un_numéro (clic sur "Ajouter au panier")
if (isset($_GET["ajouter"])) {
    // récupère le numéro du produit et le convertit en entier (sécurité)
    $id = (int) $_GET["ajouter"];
    // si le produit est déjà dans le panier
    if (isset($_SESSION["panier"][$id])) {
        // on augmente sa quantité de 1
        $_SESSION["panier"][$id]++;
    // sinon
    } else {
        // on l'ajoute avec une quantité de 1
        $_SESSION["panier"][$id] = 1;
    }
    // recharge la page avec ?ajoute=1 pour afficher un message de confirmation
    header("Location: index.php?ajoute=1#produits");
    // arrête le script après la redirection
    exit;
}

// exécute la requête qui récupère tous les produits
$requete = $pdo->query("SELECT * FROM produits");
// range tous les résultats dans un tableau
$produits = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- encodage des caractères (accents) -->
    <meta charset="UTF-8">
    <!-- adapte l'affichage aux téléphones -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- titre de l'onglet (aussi utilisé par Google) -->
    <title>LOFEBA - Le style à petit prix</title>
    <!-- relie la feuille de style -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- affiche le bandeau et le menu (fonction de connexion.php) -->
    <?php afficherMenu(); ?>

    <!-- grande bannière d'accueil (en marketing : le "hero") -->
    <section class="hero">
        <!-- accroche principale -->
        <h2>Le style à petit prix</h2>
        <!-- phrase qui donne envie -->
        <p>Des essentiels de qualité, livrés chez vous rapidement.</p>
        <!-- bouton d'appel à l'action qui descend vers les produits -->
        <a class="bouton gros" href="#produits">Découvrir la collection</a>
    </section>

    <!-- zone principale ; id="produits" sert de cible au bouton ci-dessus -->
    <main id="produits">
        <!-- si on vient d'ajouter un article -->
        <?php if (isset($_GET["ajoute"])): ?>
            <!-- message de confirmation avec un lien vers le panier -->
            <p class="message succes">✓ Article ajouté au panier ! <a href="panier.php">Voir mon panier</a></p>
        <!-- fin du if -->
        <?php endif; ?>

        <!-- titre de la section -->
        <h2>Nos produits</h2>
        <!-- grille qui contient les cartes produits -->
        <div class="grille">
            <!-- boucle : répète le bloc pour chaque produit -->
            <?php foreach ($produits as $p): ?>
                <!-- carte d'un produit -->
                <div class="carte">
                    <!-- image du produit (htmlspecialchars protège l'affichage) -->
                    <img src="images/<?= htmlspecialchars($p["image"]) ?>" alt="<?= htmlspecialchars($p["nom"]) ?>">
                    <!-- nom du produit -->
                    <h3><?= htmlspecialchars($p["nom"]) ?></h3>
                    <!-- prix -->
                    <p class="prix"><?= prix($p["prix"]) ?></p>
                    <!-- bouton qui renvoie vers index.php?ajouter=id -->
                    <a class="bouton" href="index.php?ajouter=<?= $p["id"] ?>">Ajouter au panier</a>
                </div>
            <!-- fin de la boucle -->
            <?php endforeach; ?>
        </div>
    </main>

    <!-- affiche le pied de page (fonction de connexion.php) -->
    <?php afficherPied(); ?>
</body>
</html>
