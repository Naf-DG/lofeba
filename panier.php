<?php
// inclut la connexion, la session et les fonctions
require "connexion.php";

// si l'URL contient ?retirer=un_numéro (clic sur "Retirer")
if (isset($_GET["retirer"])) {
    // supprime ce produit du panier
    unset($_SESSION["panier"][(int) $_GET["retirer"]]);
    // recharge la page proprement
    header("Location: panier.php");
    // arrête le script
    exit;
}

// si l'URL contient ?vider (clic sur "Vider le panier")
if (isset($_GET["vider"])) {
    // remet le panier à vide
    $_SESSION["panier"] = [];
    // recharge la page proprement
    header("Location: panier.php");
    // arrête le script
    exit;
}

// calcule le contenu du panier (fonction de connexion.php)
$panier = contenuPanier($pdo);
// combien il manque pour avoir la livraison gratuite
$reste = SEUIL_LIVRAISON - $panier["sousTotal"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- encodage des caractères (accents) -->
    <meta charset="UTF-8">
    <!-- adapte l'affichage aux téléphones -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- titre de l'onglet -->
    <title>LOFEBA - Mon panier</title>
    <!-- relie la feuille de style -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- affiche le bandeau et le menu -->
    <?php afficherMenu(); ?>

    <!-- zone principale -->
    <main>
        <!-- titre de la page -->
        <h2>Mon panier</h2>

        <!-- si le panier est vide -->
        <?php if (empty($panier["lignes"])): ?>
            <!-- message + bouton pour retourner aux produits -->
            <p>Votre panier est vide.</p>
            <!-- bouton vers la boutique -->
            <a class="bouton" href="index.php">Découvrir nos produits</a>
        <!-- sinon on affiche le panier -->
        <?php else: ?>
            <!-- si on n'a pas encore atteint le seuil de livraison gratuite -->
            <?php if ($reste > 0): ?>
                <!-- incite le client à ajouter des articles -->
                <p class="message info">Plus que <strong><?= prix($reste) ?></strong> pour profiter de la livraison offerte !</p>
            <!-- sinon -->
            <?php else: ?>
                <!-- félicite le client -->
                <p class="message succes">🎉 Bravo, la livraison vous est offerte !</p>
            <!-- fin du if -->
            <?php endif; ?>

            <!-- tableau du panier -->
            <table>
                <!-- ligne des titres de colonnes -->
                <tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Montant</th><th></th></tr>
                <!-- boucle : une ligne par produit du panier -->
                <?php foreach ($panier["lignes"] as $l): ?>
                    <!-- une ligne du tableau -->
                    <tr>
                        <!-- nom du produit -->
                        <td><?= htmlspecialchars($l["produit"]["nom"]) ?></td>
                        <!-- prix unitaire -->
                        <td><?= prix($l["produit"]["prix"]) ?></td>
                        <!-- quantité -->
                        <td><?= $l["quantite"] ?></td>
                        <!-- montant de la ligne -->
                        <td><?= prix($l["montant"]) ?></td>
                        <!-- lien pour retirer ce produit -->
                        <td><a class="retirer" href="panier.php?retirer=<?= $l["produit"]["id"] ?>">Retirer</a></td>
                    </tr>
                <!-- fin de la boucle -->
                <?php endforeach; ?>
            </table>

            <!-- bloc des totaux -->
            <div class="totaux">
                <!-- sous-total des articles -->
                <p>Sous-total : <?= prix($panier["sousTotal"]) ?></p>
                <!-- livraison : "Offerte" si 0, sinon le prix -->
                <p>Livraison : <?= $panier["livraison"] == 0 ? "Offerte" : prix($panier["livraison"]) ?></p>
                <!-- total à payer -->
                <p class="total">Total : <?= prix($panier["total"]) ?></p>
            </div>

            <!-- boutons d'action -->
            <div class="actions">
                <!-- lien pour vider tout le panier -->
                <a class="bouton gris" href="panier.php?vider=1">Vider le panier</a>
                <!-- lien pour continuer les achats -->
                <a class="bouton gris" href="index.php">Continuer mes achats</a>
                <!-- lien vers la page de commande -->
                <a class="bouton" href="commande.php">Passer la commande</a>
            </div>
        <!-- fin du if -->
        <?php endif; ?>
    </main>

    <!-- affiche le pied de page -->
    <?php afficherPied(); ?>
</body>
</html>
