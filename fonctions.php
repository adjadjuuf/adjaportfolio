<?php
/**
 * FICHIER : fonctions.php
 * Rôle : Regroupe les fonctions réutilisables du portfolio
 * Auteur : Adja Ndew Diouf
 */

/**
 * Nettoie une chaîne de caractères pour la sécurité (Section 8.4)
 * - trim() : retire les espaces inutiles au début et à la fin
 * - htmlspecialchars() : convertit les caractères spéciaux en entités HTML (évite les failles XSS)
 * * @param string $donnee La donnée brute envoyée par le formulaire
 * @return string La donnée nettoyée
 */
function nettoyer($donnee) {
    $donnee = trim($donnee);
    $donnee = htmlspecialchars($donnee);
    return $donnee;
}

/**
 * Vérifie si un champ obligatoire est bien rempli
 * * @param string $valeur La valeur à tester
 * @return bool True si le champ n'est pas vide, False sinon
 */
function est_rempli($valeur) {
    return !empty(trim($valeur));
}

/**
 * Tu pourras ajouter ici d'autres fonctions plus tard, 
 * par exemple pour formater les dates de tes projets.
 */
?>