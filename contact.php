<?php
/* Traitement du formulaire de contact. Rien n'est enregistré sur le serveur : le message part par e-mail. */

function traiter_contact(): array
{
    $champs = ['nom' => '', 'email' => '', 'message' => ''];
    $erreurs = [];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $etat = $_SESSION['contact_etat'] ?? null;
        unset($_SESSION['contact_etat']);
        return ['champs' => $champs, 'erreurs' => [], 'etat' => $etat];
    }

    foreach ($champs as $cle => $_) {
        $valeur = $_POST[$cle] ?? '';
        $champs[$cle] = is_string($valeur) ? trim($valeur) : '';
    }
    $jeton = $_POST['jeton'] ?? '';

    // Champ piège : invisible pour une personne, souvent rempli par les robots
    if (($_POST['site_web'] ?? '') !== '') {
        rediriger('ok');
    }
    if (!is_string($jeton) || !hash_equals($_SESSION['jeton'] ?? '', $jeton)) {
        $erreurs['general'] = 'La page a expiré. Vérifiez votre message et envoyez-le à nouveau.';
    }
    if (time() - ($_SESSION['dernier_envoi'] ?? 0) < 60) {
        $erreurs['general'] = "Un message vient d'être envoyé. Patientez une minute avant d'en envoyer un autre.";
    }

    // Pas de retour à la ligne dans le nom : cela évite l'injection d'en-têtes dans l'e-mail
    $champs['nom'] = trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $champs['nom']));
    if (longueur($champs['nom']) < 2 || longueur($champs['nom']) > 80) {
        $erreurs['nom'] = 'Indiquez votre nom (2 à 80 caractères).';
    }
    if (strlen($champs['email']) > 150 || !filter_var($champs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Indiquez une adresse e-mail valide, par exemple nom@entreprise.fr.';
    }
    if (longueur($champs['message']) < 20 || longueur($champs['message']) > 3000) {
        $erreurs['message'] = 'Écrivez un message de 20 à 3 000 caractères.';
    }
    if ($erreurs) {
        return ['champs' => $champs, 'erreurs' => $erreurs, 'etat' => null];
    }

    $sujet = '=?UTF-8?B?' . base64_encode('Portfolio : message de ' . $champs['nom']) . '?=';
    $corps = "Nom : {$champs['nom']}\nE-mail : {$champs['email']}\n\n{$champs['message']}\n";
    $entetes = [
        'Reply-To' => $champs['email'],
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ];
    if (!@mail(EMAIL_CONTACT, $sujet, chunk_split(base64_encode($corps)), $entetes)) {
        $erreurs['general'] = "Le message n'a pas pu partir. Écrivez-moi directement à " . EMAIL_CONTACT . '.';
        return ['champs' => $champs, 'erreurs' => $erreurs, 'etat' => null];
    }
    $_SESSION['dernier_envoi'] = time();
    rediriger('ok');
}

function longueur(string $texte): int
{
    return preg_match_all('/./us', $texte) ?: 0;
}

// Redirection après envoi : recharger la page ne renvoie pas le message
function rediriger(string $etat): never
{
    $_SESSION['contact_etat'] = $etat;
    header('Location: ./#contacts', true, 303);
    exit;
}
