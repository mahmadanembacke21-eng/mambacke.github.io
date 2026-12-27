<?php
declare(strict_types=1);

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
$_SESSION['jeton'] ??= bin2hex(random_bytes(32));

header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

require __DIR__ . '/includes/donnees.php';
require __DIR__ . '/includes/contact.php';

// Protège l'affichage contre l'injection de code (XSS)
function e(string $texte): string
{
    $texte = htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    return str_replace([' :', ' ?', ' !'], ["\u{A0}:", "\u{A0}?", "\u{A0}!"], $texte);
}

$contact = traiter_contact();

function etapes(array $liste): void
{
    foreach ($liste as $x): ?>
        <article class="etape apparait">
            <h3><?= e($x['titre']) ?></h3>
            <p class="lieu"><strong><?= e($x['date']) ?></strong>, <?= e($x['lieu']) ?></p>
            <?php if (!empty($x['texte'])): ?><p><?= e($x['texte']) ?></p><?php endif ?>
            <?php if (!empty($x['points'])): ?>
                <ul><?php foreach ($x['points'] as $p): ?><li><?= e($p) ?></li><?php endforeach ?></ul>
            <?php endif ?>
        </article>
    <?php endforeach;
}

function erreur(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? '<span class="erreur" id="err-' . $champ . '">' . e($erreurs[$champ]) . '</span>' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahamadane Mbacke – Portfolio Réseaux, Systèmes et Cybersécurité</title>
    <meta name="description" content="Portfolio de Mahamadane Mbacke, étudiant en BUT3 Réseaux et Télécommunications, parcours Cybersécurité. Recherche un stage d'avril à juillet 2027.">
    <script src="js/theme.js"></script>
    <link rel="icon" href="images/icone.svg" type="image/svg+xml">
    <link rel="stylesheet" href="style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
<a class="evitement" href="#about">Aller au contenu</a>

<header class="barre">
    <a class="marque" href="#accueil">Mahamadane Mbacke</a>
    <button class="menu-bouton" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav id="menu" aria-label="Navigation principale">
        <?php foreach ($menu as $id => $nom): ?><a href="#<?= $id ?>"><?= e($nom) ?></a><?php endforeach ?>
    </nav>
    <button class="theme-bouton" type="button">Sombre</button>
    <div class="progression" aria-hidden="true"></div>
</header>

<div class="hero" id="accueil">
    <canvas id="reseau" aria-hidden="true"></canvas>
    <div class="hero-contenu">
        <div class="hero-texte">
            <img id="moncv" src="images/photo.jpg" alt="Portrait de Mahamadane Mbacke" width="140" height="140">
            <h1>Mahamadane Mbacke</h1>
            <p class="role">Étudiant en BUT3 Réseaux et Télécommunications, parcours <span id="role">Cybersécurité</span></p>
            <p>Je recherche un stage d'avril à juillet 2027.</p>
            <p class="actions">
                <a class="bouton clair" href="#projets">Voir mes projets</a>
                <a class="bouton contour" href="#contacts">Me contacter</a>
            </p>
        </div>
        <div class="terminal" hidden>
            <div class="terminal-titre">Terminal : tapez une commande ou choisissez-en une</div>
            <div class="terminal-sortie" role="log" aria-live="polite" tabindex="0" aria-label="Résultats du terminal"></div>
            <form class="terminal-saisie">
                <label for="commande">visiteur@portfolio:~$</label>
                <input id="commande" type="text" autocomplete="off" autocapitalize="off" spellcheck="false" maxlength="40">
            </form>
            <div class="terminal-choix"></div>
        </div>
    </div>
</div>

<main>
<section id="about">
    <h2>À propos de moi</h2>
    <div class="apparait texte">
        <p>Je m'appelle <strong>Mahamadane Mbacke</strong> et je suis étudiant en <strong>troisième année de BUT Réseaux et Télécommunications, parcours Cybersécurité</strong>, à l'Université Clermont Auvergne.</p>
        <p>Je recherche un <strong>stage d'avril à juillet 2027</strong> en administration réseaux, systèmes et sécurité informatique. Il pourrait aboutir à une <strong>alternance de deux ans</strong> à partir de septembre 2027, dans le cadre d'un master.</p>
        <p>Ma démarche repose sur <strong>la curiosité</strong>, <strong>l'adaptabilité</strong>, <strong>le sens de l'écoute</strong> et <strong>l'esprit critique</strong>.</p>
    </div>
</section>

<section id="formations">
    <h2>Formations</h2>
    <div class="frise"><?php etapes($formations) ?></div>
</section>

<section id="experiences">
    <h2>Expériences</h2>
    <div class="frise"><?php etapes($experiences) ?></div>
</section>

<section id="competences">
    <h2>Compétences</h2>
    <div class="cyber apparait">
        <h3>Cybersécurité</h3>
        <div class="grille quatre">
            <?php foreach ($cyber as $nom => $outils): ?>
                <div>
                    <h4><?= e($nom) ?></h4>
                    <ul class="etiquettes"><?php foreach ($outils as $o): ?><li><?= e($o) ?></li><?php endforeach ?></ul>
                </div>
            <?php endforeach ?>
        </div>
    </div>
    <div class="grille">
        <?php foreach ($competences as $famille => $liste): ?>
            <div class="bloc apparait">
                <h3><?= e($famille) ?></h3>
                <?php foreach ($liste as $nom => $detail): ?>
                    <h4><?= e($nom) ?></h4>
                    <?php if ($detail !== ''): ?><p><?= e($detail) ?></p><?php endif ?>
                <?php endforeach ?>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section id="projets">
    <h2>Mes projets</h2>
    <div class="filtres" role="group" aria-label="Filtrer les projets" hidden>
        <button type="button" data-filtre="tous" aria-pressed="true">Tous</button>
        <?php foreach ($categories as $id => $nom): ?><button type="button" data-filtre="<?= $id ?>" aria-pressed="false"><?= e($nom) ?></button><?php endforeach ?>
    </div>
    <p class="cache" id="filtre-etat" role="status"></p>
    <div class="projects-container">
        <?php foreach ($projets as $p): ?>
            <article class="project apparait" id="<?= $p['id'] ?>" data-categories="<?= implode(' ', $p['categories']) ?>">
                <?php if (!empty($p['image'])): ?><img src="images/<?= e($p['image']) ?>" alt="<?= e($p['alt']) ?>" loading="lazy"><?php endif ?>
                <h3><span class="numero"><?= e($p['nom']) ?></span> <?= e($p['titre']) ?></h3>
                <p><?= e($p['resume']) ?></p>
                <ul class="etiquettes"><?php foreach ($p['outils'] as $o): ?><li><?= e($o) ?></li><?php endforeach ?></ul>
                <div class="details">
                    <?php foreach ($p['details'] as $titre => $texte): ?><p><strong><?= e($titre) ?>&nbsp;:</strong><br><?= e($texte) ?></p><?php endforeach ?>
                </div>
                <button class="ouvrir" type="button" hidden>Voir le détail<span class="cache"> du projet <?= e($p['nom']) ?></span></button>
            </article>
        <?php endforeach ?>
    </div>

    <div class="attaque apparait">
        <h3>SAE 5.03 : suivre l'attaque, étape par étape</h3>
        <p class="attaque-aide">Pour chaque étape du scénario : l'action de l'attaquant, sa détection et la protection.</p>
        <ol>
            <?php foreach ($attaque as $i => [$nom, $action, $detection, $protection]): ?>
                <li>
                    <h4><?= $i + 1 ?>. <?= e($nom) ?></h4>
                    <dl>
                        <div class="rouge"><dt>Attaque</dt><dd><?= e($action) ?></dd></div>
                        <div class="orange"><dt>Détection</dt><dd><?= e($detection) ?></dd></div>
                        <div class="vert"><dt>Protection</dt><dd><?= e($protection) ?></dd></div>
                    </dl>
                </li>
            <?php endforeach ?>
        </ol>
    </div>
</section>

<section id="divers">
    <h2>Divers</h2>
    <h3>Lecture</h3>
    <div class="avec-images">
        <p>Depuis le collège, la lecture est l'une de mes grandes passions&nbsp;: histoire, littérature et développement personnel. <cite>Une si longue lettre</cite>, de Mariama Bâ, raconte les difficultés que rencontrent des femmes sénégalaises dans la vie conjugale. <cite>Un long chemin vers la liberté</cite>, de Nelson Mandela, a changé mon regard sur la tolérance&nbsp;: à travers son autobiographie, il dénonce les injustices subies par son peuple et défend l'égale dignité de tous.</p>
        <div class="livres">
            <img src="images/une_si_longue_lettre.png" alt="Couverture du livre Une si longue lettre" loading="lazy">
            <img src="images/unlongchemin.png" alt="Couverture du livre Un long chemin vers la liberté" loading="lazy">
        </div>
    </div>
    <h3>Écriture et actualité internationale</h3>
    <div class="avec-images">
        <p>J'écris des articles engagés et je suis de près les débats politiques et les relations internationales, notamment les relations entre la France et l'Afrique et l'émergence des BRICS. Cela m'apprend à me documenter, à croiser les sources et à argumenter.</p>
        <img class="photo" src="images/journaux.jpg" alt="Pile de journaux" loading="lazy">
    </div>
    <h3>Sport</h3>
    <p>Je pratique le football en amateur et la course à pied, seul et en groupe.</p>
</section>

<section id="cv" class="centre">
    <h2>CV</h2>
    <a class="bouton" href="<?= FICHIER_CV ?>" target="_blank" rel="noopener">Voir mon CV (PDF)</a>
</section>

<section id="contacts">
    <h2>Contacts</h2>
    <div class="contact-grille">
        <div>
            <p>Vous proposez un stage ou une alternance&nbsp;? Écrivez-moi avec le formulaire ou directement&nbsp;:</p>
            <p><strong>E-mail&nbsp;:</strong> <a id="adresse" href="mailto:<?= EMAIL_CONTACT ?>"><?= EMAIL_CONTACT ?></a></p>
            <p><button class="copier" type="button" hidden>Copier l'adresse</button></p>
            <p><strong>LinkedIn&nbsp;:</strong> <a href="<?= LINKEDIN ?>" target="_blank" rel="noopener">Mahamadane Mbacke</a></p>
        </div>
        <form method="post" action="./#contacts" id="formulaire" novalidate>
            <?php if ($contact['etat'] === 'ok'): ?><p class="succes" role="status">Merci, votre message a été envoyé. Je vous répondrai par e-mail.</p><?php endif ?>
            <?php if (isset($contact['erreurs']['general'])): ?><p class="erreur" role="alert"><?= e($contact['erreurs']['general']) ?></p><?php endif ?>
            <input type="hidden" name="jeton" value="<?= $_SESSION['jeton'] ?>">
            <p class="piege" aria-hidden="true"><label>Ne pas remplir <input type="text" name="site_web" tabindex="-1" autocomplete="off"></label></p>
            <?php foreach (['nom' => ['Nom', 'text', 'name', 80], 'email' => ['E-mail', 'email', 'email', 150]] as $cle => [$label, $type, $auto, $max]): ?>
                <p><label for="<?= $cle ?>"><?= $label ?></label>
                <input id="<?= $cle ?>" name="<?= $cle ?>" type="<?= $type ?>" autocomplete="<?= $auto ?>" maxlength="<?= $max ?>" required value="<?= htmlspecialchars($contact['champs'][$cle], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"<?= isset($contact['erreurs'][$cle]) ? ' aria-invalid="true" aria-describedby="err-' . $cle . '"' : '' ?>>
                <?= erreur($contact['erreurs'], $cle) ?></p>
            <?php endforeach ?>
            <p><label for="message">Message</label>
            <textarea id="message" name="message" rows="6" maxlength="3000" required<?= isset($contact['erreurs']['message']) ? ' aria-invalid="true" aria-describedby="err-message"' : '' ?>><?= htmlspecialchars($contact['champs']['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea>
            <?= erreur($contact['erreurs'], 'message') ?></p>
            <button class="bouton" type="submit">Envoyer le message</button>
            <p class="petit">Vos informations servent uniquement à vous répondre. Elles ne sont pas enregistrées sur ce site.</p>
        </form>
    </div>
</section>
</main>

<dialog id="fenetre" aria-labelledby="fenetre-titre">
    <button class="fermer" type="button">Fermer</button>
    <h2 id="fenetre-titre"></h2>
    <div id="fenetre-contenu"></div>
</dialog>

<footer><p>&copy; <?= date('Y') ?> Mahamadane Mbacke. Tous droits réservés.</p></footer>
</body>
</html>
