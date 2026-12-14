<?php
// inclut la connexion, la session et les fonctions
require "connexion.php";

// texte du message à afficher (vide au départ)
$message = "";
// type du message : "succes", "annule" ou "erreur" (sert pour la couleur)
$type = "";
// calcule le contenu du panier (fonction de connexion.php)
$panier = contenuPanier($pdo);

// si le formulaire a été envoyé (méthode POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // si le client a cliqué sur "Annuler la commande"
    if ($_POST["action"] === "annuler") {
        // type annulé (message orange)
        $type = "annule";
        // message d'annulation ; le panier est gardé
        $message = "Votre commande a été annulée. Aucun paiement n'a été effectué. Vos articles sont toujours dans votre panier.";

    // sinon, le client a cliqué sur "Payer"
    } else {
        // récupère le nom en enlevant les espaces au début et à la fin
        $nom = trim($_POST["nom"]);
        // récupère l'email
        $email = trim($_POST["email"]);
        // récupère l'adresse
        $adresse = trim($_POST["adresse"]);
        // récupère le moyen de paiement choisi ("" si aucun)
        $paiement = $_POST["paiement"] ?? "";
        // récupère le numéro de carte en enlevant les espaces
        $carte = str_replace(" ", "", $_POST["carte"] ?? "");
        // récupère la date d'expiration (format MM/AA)
        $expiration = $_POST["expiration"] ?? "";
        // récupère le code de sécurité
        $cvv = $_POST["cvv"] ?? "";

        // si un champ est vide ou si le panier est vide
        if ($nom === "" || $email === "" || $adresse === "" || $paiement === "" || empty($panier["lignes"])) {
            // type erreur (message rouge)
            $type = "erreur";
            // message d'erreur
            $message = "Veuillez remplir tous les champs et choisir un moyen de paiement.";

        // si paiement par carte et carte invalide (16 chiffres, MM/AA, 3 chiffres)
        } elseif ($paiement === "Carte bancaire" && (!preg_match('/^[0-9]{16}$/', $carte) || !preg_match('/^(0[1-9]|1[0-2])\/[0-9]{2}$/', $expiration) || !preg_match('/^[0-9]{3}$/', $cvv))) {
            // type erreur
            $type = "erreur";
            // message d'erreur pour la carte
            $message = "Paiement refusé : vérifiez le numéro de carte (16 chiffres), la date (MM/AA) et le code (3 chiffres).";

        // sinon tout est bon : le paiement (simulé) est accepté
        } else {
            // prépare l'insertion de la commande (les ? protègent des injections SQL)
            $insertion = $pdo->prepare("INSERT INTO commandes (nom, email, adresse, total, paiement) VALUES (?, ?, ?, ?, ?)");
            // exécute l'insertion (on n'enregistre JAMAIS le numéro de carte)
            $insertion->execute([$nom, $email, $adresse, $panier["total"], $paiement]);
            // récupère le numéro de la commande créée
            $numero = $pdo->lastInsertId();
            // vide le panier puisque la commande est payée
            $_SESSION["panier"] = [];
            // type succès (message vert)
            $type = "succes";
            // message de confirmation
            $message = "Paiement accepté ! Merci $nom, votre commande n°$numero est validée. Vous recevrez votre colis dans les plus brefs délais.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- encodage des caractères (accents) -->
    <meta charset="UTF-8">
    <!-- adapte l'affichage aux téléphones -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- titre de l'onglet -->
    <title>LOFEBA - Commande</title>
    <!-- relie la feuille de style -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- affiche le bandeau et le menu -->
    <?php afficherMenu(); ?>

    <!-- zone principale -->
    <main>
        <!-- si la commande est payée ou annulée : on affiche seulement le message -->
        <?php if ($type === "succes" || $type === "annule"): ?>
            <!-- boîte de résultat (la classe donne la couleur) -->
            <div class="resultat <?= $type ?>">
                <!-- grand symbole : ✅ si payé, ❌ si annulé -->
                <p class="symbole"><?= $type === "succes" ? "✅" : "❌" ?></p>
                <!-- titre selon le cas -->
                <h2><?= $type === "succes" ? "Commande validée" : "Commande annulée" ?></h2>
                <!-- le message (protégé par htmlspecialchars) -->
                <p><?= htmlspecialchars($message) ?></p>
                <!-- bouton vers la boutique -->
                <a class="bouton" href="index.php">Retour à la boutique</a>
            </div>

        <!-- sinon, si le panier est vide -->
        <?php elseif (empty($panier["lignes"])): ?>
            <!-- titre -->
            <h2>Passer commande</h2>
            <!-- message -->
            <p>Votre panier est vide.</p>
            <!-- bouton vers la boutique -->
            <a class="bouton" href="index.php">Découvrir nos produits</a>

        <!-- sinon on affiche le formulaire de paiement -->
        <?php else: ?>
            <!-- titre -->
            <h2>Finaliser ma commande</h2>
            <!-- message d'erreur éventuel -->
            <?php if ($type === "erreur"): ?>
                <!-- le message en rouge -->
                <p class="message erreur"><?= htmlspecialchars($message) ?></p>
            <!-- fin du if -->
            <?php endif; ?>

            <!-- deux colonnes : formulaire à gauche, récapitulatif à droite -->
            <div class="deux-colonnes">
                <!-- formulaire envoyé à cette même page en POST -->
                <form method="post" action="commande.php">
                    <!-- sous-titre -->
                    <h3>1. Vos coordonnées</h3>
                    <!-- texte du champ nom -->
                    <label>Nom complet</label>
                    <!-- champ nom ; value garde ce qui a été tapé en cas d'erreur -->
                    <input type="text" name="nom" value="<?= htmlspecialchars($_POST["nom"] ?? "") ?>" required>
                    <!-- texte du champ email -->
                    <label>Email</label>
                    <!-- champ email, le navigateur vérifie le format -->
                    <input type="email" name="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" required>
                    <!-- texte du champ adresse -->
                    <label>Adresse de livraison</label>
                    <!-- zone de texte pour l'adresse -->
                    <textarea name="adresse" required><?= htmlspecialchars($_POST["adresse"] ?? "") ?></textarea>

                    <!-- sous-titre -->
                    <h3>2. Moyen de paiement</h3>
                    <!-- choix 1 : carte bancaire (id="choix-carte" sert au CSS) -->
                    <label class="choix"><input type="radio" name="paiement" value="Carte bancaire" id="choix-carte" required> 💳 Carte bancaire</label>
                    <!-- champs de la carte, visibles seulement si "Carte bancaire" est coché (voir style.css) -->
                    <div class="champs-carte">
                        <!-- numéro de carte -->
                        <input type="text" name="carte" placeholder="Numéro de carte (16 chiffres)" maxlength="19">
                        <!-- date d'expiration -->
                        <input type="text" name="expiration" placeholder="MM/AA" maxlength="5">
                        <!-- code de sécurité -->
                        <input type="text" name="cvv" placeholder="CVV" maxlength="3">
                    </div>
                    <!-- choix 2 : PayPal -->
                    <label class="choix"><input type="radio" name="paiement" value="PayPal"> 🅿️ PayPal</label>
                    <!-- choix 3 : paiement à la livraison -->
                    <label class="choix"><input type="radio" name="paiement" value="Paiement à la livraison"> 📦 Paiement à la livraison</label>

                    <!-- bouton Payer : envoie action=payer -->
                    <button type="submit" name="action" value="payer" class="bouton gros">🔒 Payer <?= prix($panier["total"]) ?></button>
                    <!-- bouton Annuler : envoie action=annuler ; formnovalidate saute les champs obligatoires -->
                    <button type="submit" name="action" value="annuler" class="bouton gris" formnovalidate>Annuler la commande</button>
                    <!-- précision honnête pour le jury -->
                    <p class="petit">Paiement simulé : aucune somme n'est réellement débitée.</p>
                </form>

                <!-- récapitulatif de la commande -->
                <aside class="recap">
                    <!-- titre -->
                    <h3>Récapitulatif</h3>
                    <!-- boucle : une ligne par produit -->
                    <?php foreach ($panier["lignes"] as $l): ?>
                        <!-- quantité × nom ... montant -->
                        <p><?= $l["quantite"] ?> × <?= htmlspecialchars($l["produit"]["nom"]) ?> <span><?= prix($l["montant"]) ?></span></p>
                    <!-- fin de la boucle -->
                    <?php endforeach; ?>
                    <!-- ligne de séparation -->
                    <hr>
                    <!-- livraison -->
                    <p>Livraison <span><?= $panier["livraison"] == 0 ? "Offerte" : prix($panier["livraison"]) ?></span></p>
                    <!-- total -->
                    <p class="total">Total <span><?= prix($panier["total"]) ?></span></p>
                </aside>
            </div>
        <!-- fin du if -->
        <?php endif; ?>
    </main>

    <!-- affiche le pied de page -->
    <?php afficherPied(); ?>
</body>
</html>
