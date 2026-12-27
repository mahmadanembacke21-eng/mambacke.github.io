'use strict';
const $ = (s, p = document) => p.querySelector(s);
const $$ = (s, p = document) => [...p.querySelectorAll(s)];
const racine = document.documentElement;
const calme = matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Mode sombre ---------- */
const boutonTheme = $('.theme-bouton');
function changerTheme(theme, garder) {
  racine.dataset.theme = theme;
  boutonTheme.textContent = theme === 'sombre' ? 'Clair' : 'Sombre';
  boutonTheme.setAttribute('aria-label', theme === 'sombre' ? 'Clair : passer en mode clair' : 'Sombre : passer en mode sombre');
  if (garder) try { localStorage.setItem('theme', theme); } catch (e) {}
}
const inverserTheme = () => changerTheme(racine.dataset.theme === 'sombre' ? 'clair' : 'sombre', true);
changerTheme(racine.dataset.theme, false);
boutonTheme.addEventListener('click', inverserTheme);

/* ---------- Menu du téléphone ---------- */
const boutonMenu = $('.menu-bouton'), menu = $('#menu');
function ouvrirMenu(oui) {
  menu.classList.toggle('ouvert', oui);
  boutonMenu.setAttribute('aria-expanded', oui);
}
boutonMenu.addEventListener('click', () => ouvrirMenu(!menu.classList.contains('ouvert')));
menu.addEventListener('click', e => { if (e.target.closest('a')) ouvrirMenu(false); });
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && menu.classList.contains('ouvert')) { ouvrirMenu(false); boutonMenu.focus(); }
});

/* ---------- Défilement : progression et rubrique active ---------- */
const liens = $$('#menu a'), sections = liens.map(a => $(a.getAttribute('href')));
let attente = false;
function auDefilement() {
  attente = false;
  const max = racine.scrollHeight - innerHeight;
  $('.progression').style.transform = `scaleX(${max > 0 ? Math.min(1, scrollY / max) : 0})`;
  let actif = -1;
  sections.forEach((s, i) => { if (s.getBoundingClientRect().top < innerHeight * 0.35) actif = i; });
  if (scrollY >= max - 2) actif = sections.length - 1;
  liens.forEach((a, i) => i === actif ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current'));
}
addEventListener('scroll', () => { if (!attente) { attente = true; requestAnimationFrame(auDefilement); } }, { passive: true });
addEventListener('resize', auDefilement);
auDefilement();

/* ---------- Apparition des blocs ---------- */
if (!calme && 'IntersectionObserver' in window) {
  const observateur = new IntersectionObserver(entrees => entrees.forEach(x => {
    if (x.isIntersecting) { x.target.classList.add('visible'); observateur.unobserve(x.target); }
  }), { rootMargin: '0px 0px -6% 0px' });
  $$('.apparait').forEach(x => {
    if (x.getBoundingClientRect().top > innerHeight) { x.classList.add('attend'); observateur.observe(x); }
  });
  addEventListener('beforeprint', () => $$('.attend').forEach(x => x.classList.add('visible')));
}

/* ---------- Texte animé de l'accueil ---------- */
if (!calme) {
  const zone = $('#role'), mots = ['Cybersécurité', 'administration réseaux', 'administration systèmes'];
  const phrase = zone.closest('p');
  const fixe = document.createElement('span');
  fixe.className = 'cache';
  fixe.textContent = phrase.textContent;
  const visible = document.createElement('span');
  visible.setAttribute('aria-hidden', 'true');
  visible.append('BUT3 Réseaux et Télécommunications', document.createElement('br'), zone);
  phrase.replaceChildren(fixe, visible);
  let mot = 0, n = mots[0].length, efface = true;
  const ecrire = () => {
    n += efface ? -1 : 1;
    zone.textContent = mots[mot].slice(0, n) || '\u200b';
    let delai = efface ? 35 : 70;
    if (!efface && n === mots[mot].length) { efface = true; delai = 2600; }
    else if (efface && n === 0) { efface = false; mot = (mot + 1) % mots.length; delai = 300; }
    setTimeout(ecrire, delai);
  };
  setTimeout(ecrire, 2600);
}

/* ---------- Réseau animé en fond ---------- */
(function () {
  const toile = $('#reseau'), c = toile.getContext('2d');
  let l, h, points, visible = true, boucle = 0;
  const souris = { x: -999, y: -999 };
  function preparer() {
    const d = Math.min(devicePixelRatio || 1, 2);
    l = toile.clientWidth; h = toile.clientHeight;
    toile.width = l * d; toile.height = h * d; c.setTransform(d, 0, 0, d, 0, 0);
    points = Array.from({ length: Math.min(70, Math.round(l * h / 11000)) }, () => ({
      x: Math.random() * l, y: Math.random() * h, vx: (Math.random() - .5) * .35, vy: (Math.random() - .5) * .35
    }));
    dessiner();
  }
  function relier(a, b, portee, force) {
    const d = Math.hypot(a.x - b.x, a.y - b.y);
    if (d > portee) return;
    c.strokeStyle = `rgba(168,235,196,${(1 - d / portee) * force})`;
    c.beginPath(); c.moveTo(a.x, a.y); c.lineTo(b.x, b.y); c.stroke();
  }
  function dessiner() {
    c.clearRect(0, 0, l, h);
    points.forEach((p, i) => {
      for (let j = i + 1; j < points.length; j++) relier(p, points[j], 125, .32);
      relier(p, souris, 170, .7);
      c.fillStyle = 'rgba(190,245,212,.7)';
      c.beginPath(); c.arc(p.x, p.y, 2, 0, 7); c.fill();
    });
  }
  function avancer() {
    points.forEach(p => {
      p.x += p.vx; p.y += p.vy;
      if (p.x < 0 || p.x > l) p.vx *= -1;
      if (p.y < 0 || p.y > h) p.vy *= -1;
    });
    dessiner();
    boucle = visible && !document.hidden ? requestAnimationFrame(avancer) : 0;
  }
  const relancer = () => { if (!calme && !boucle && visible && !document.hidden) boucle = requestAnimationFrame(avancer); };
  preparer();
  let largeur = innerWidth;
  addEventListener('resize', () => { if (innerWidth !== largeur) { largeur = innerWidth; preparer(); } });
  if (calme) return;
  $('.hero').addEventListener('pointermove', e => {
    const r = toile.getBoundingClientRect(); souris.x = e.clientX - r.left; souris.y = e.clientY - r.top;
  });
  $('.hero').addEventListener('pointerleave', () => { souris.x = souris.y = -999; });
  new IntersectionObserver(x => { visible = x[0].isIntersecting; relancer(); }).observe(toile);
  document.addEventListener('visibilitychange', relancer);
  relancer();
})();

/* ---------- Terminal ---------- */
(function () {
  const terminal = $('.terminal'), sortie = $('.terminal-sortie'), saisie = $('#commande');
  terminal.hidden = false;
  const aller = id => { $(id).scrollIntoView({ behavior: calme ? 'auto' : 'smooth' }); };
  const historique = []; let position = 0;
  const commandes = {
    aide: () => 'Commandes : ' + Object.keys(commandes).join(', '),
    whoami: () => 'Mahamadane Mbacke, étudiant en BUT3 Réseaux et Télécommunications, parcours Cybersécurité.',
    stage: () => "Recherche : stage d'avril à juillet 2027, puis alternance de deux ans en master.\nDomaine : réseaux, systèmes et sécurité.",
    cyber: () => $$('.cyber .grille > div').map(b => $('h4', b).textContent + ' : ' + $$('li', b).map(x => x.textContent).join(', ')).join('\n'),
    projets: () => $$('.project h3').map(x => x.textContent.trim().replace(/\s+/g, ' ')).join('\n'),
    contact: () => { aller('#contacts'); return $('#adresse').textContent; },
    theme: () => { inverserTheme(); return 'Affichage : mode ' + racine.dataset.theme + '.'; },
    clear: () => { sortie.replaceChildren(); return null; }
  };
  function ligne(texte, classe) {
    const p = document.createElement('p');
    p.textContent = texte; if (classe) p.className = classe;
    sortie.append(p);
  }
  function executer(brut) {
    const nom = brut.trim().toLowerCase();
    if (!nom) return;
    historique.push(nom); position = historique.length;
    ligne('$ ' + brut.trim(), 'invite');
    const f = Object.hasOwn(commandes, nom) ? commandes[nom] : null;
    const r = f ? f() : `Commande inconnue : ${nom}. Tapez « aide ».`;
    if (r !== null) ligne(r);
    sortie.scrollTop = sortie.scrollHeight;
  }
  $('.terminal-saisie').addEventListener('submit', e => { e.preventDefault(); executer(saisie.value); saisie.value = ''; });
  saisie.addEventListener('keydown', e => {
    if (e.key !== 'ArrowUp' && e.key !== 'ArrowDown') return;
    e.preventDefault();
    position = Math.max(0, Math.min(historique.length, position + (e.key === 'ArrowUp' ? -1 : 1)));
    saisie.value = historique[position] || '';
  });
  ['whoami', 'stage', 'cyber', 'projets', 'contact'].forEach(nom => {
    const b = document.createElement('button');
    b.type = 'button'; b.textContent = nom; b.addEventListener('click', () => executer(nom));
    $('.terminal-choix').append(b);
  });
  ligne('$ whoami', 'invite'); ligne(commandes.whoami());
})();

/* ---------- Filtre et détail des projets ---------- */
$('.filtres').hidden = false;
$('.filtres').addEventListener('click', e => {
  const b = e.target.closest('button'); if (!b) return;
  $$('.filtres button').forEach(x => x.setAttribute('aria-pressed', x === b));
  let n = 0;
  $$('.project').forEach(p => {
    p.hidden = b.dataset.filtre !== 'tous' && !p.dataset.categories.split(' ').includes(b.dataset.filtre);
    if (!p.hidden) { n++; p.classList.add('visible'); }
  });
  $('#filtre-etat').textContent = n + (n > 1 ? ' projets affichés' : ' projet affiché');
});

const fenetre = $('#fenetre');
$$('.project').forEach(p => {
  const b = $('.ouvrir', p); b.hidden = false;
  b.addEventListener('click', () => {
    $('#fenetre-titre').textContent = $('h3', p).textContent.trim().replace(/\s+/g, ' ');
    const image = $(':scope > img', p);
    $('#fenetre-contenu').replaceChildren(
      ...(image ? [image.cloneNode()] : []),
      ...[...$('.details', p).children].map(x => x.cloneNode(true)),
      $('.etiquettes', p).cloneNode(true)
    );
    fenetre.showModal(); fenetre.scrollTop = 0;
  });
});
$('.fermer').addEventListener('click', () => fenetre.close());
fenetre.addEventListener('click', e => { if (e.target === fenetre) fenetre.close(); });

/* ---------- Étapes de l'attaque ---------- */
(function () {
  const bloc = $('.attaque'), etapes = $$('li', bloc), pas = document.createElement('div');
  pas.className = 'pas'; pas.setAttribute('role', 'tablist'); pas.setAttribute('aria-label', "Étapes de l'attaque");
  const boutons = etapes.map((li, i) => {
    const b = document.createElement('button');
    b.type = 'button'; b.id = 'pas-' + i; b.textContent = $('h4', li).textContent;
    b.setAttribute('role', 'tab'); b.setAttribute('aria-controls', 'etape-' + i);
    li.id = 'etape-' + i; li.setAttribute('role', 'tabpanel'); li.setAttribute('aria-labelledby', b.id);
    b.addEventListener('click', () => montrer(i));
    pas.append(b); return b;
  });
  $('ol', bloc).setAttribute('role', 'presentation');
  $('ol', bloc).before(pas); bloc.classList.add('interactif');
  function montrer(i) {
    etapes.forEach((li, j) => { li.hidden = j !== i; });
    boutons.forEach((b, j) => {
      b.setAttribute('aria-selected', j === i); b.tabIndex = j === i ? 0 : -1; b.classList.toggle('passe', j < i);
    });
  }
  pas.addEventListener('keydown', e => {
    const sens = { ArrowRight: 1, ArrowLeft: -1 }[e.key]; if (!sens) return;
    const i = (boutons.indexOf(document.activeElement) + sens + boutons.length) % boutons.length;
    montrer(i); boutons[i].focus();
  });
  montrer(0);
})();

/* ---------- Contact ---------- */
const copier = $('.copier');
if (navigator.clipboard) {
  copier.hidden = false;
  copier.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText($('#adresse').textContent); copier.textContent = 'Adresse copiée'; }
    catch (e) { copier.textContent = 'Copie impossible'; }
    setTimeout(() => { copier.textContent = "Copier l'adresse"; }, 2000);
  });
}
// Site statique : le formulaire vérifie les champs puis ouvre la messagerie du visiteur
$('#formulaire').addEventListener('submit', e => {
  e.preventDefault();
  const regles = {
    nom: [v => v.length >= 2, 'Indiquez votre nom (2 à 80 caractères).'],
    email: [v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v), 'Indiquez une adresse e-mail valide, par exemple nom@entreprise.fr.'],
    message: [v => v.length >= 20, 'Écrivez un message de 20 à 3 000 caractères.']
  };
  let premier = null;
  for (const [nom, [valide, texte]] of Object.entries(regles)) {
    const champ = $('#' + nom);
    $('#err-' + nom)?.remove(); champ.removeAttribute('aria-invalid'); champ.removeAttribute('aria-describedby');
    if (valide(champ.value.trim())) continue;
    const s = document.createElement('span');
    s.className = 'erreur'; s.id = 'err-' + nom; s.textContent = texte;
    champ.after(s); champ.setAttribute('aria-invalid', 'true'); champ.setAttribute('aria-describedby', s.id);
    premier ??= champ;
  }
  if (premier) { premier.focus(); return; }
  const v = id => $('#' + id).value.trim();
  const sujet = 'Portfolio : message de ' + v('nom');
  const corps = `Nom : ${v('nom')}\nE-mail : ${v('email')}\n\n${v('message')}`.replace(/\r?\n/g, '\r\n');
  location.href = `${$('#adresse').href}?subject=${encodeURIComponent(sujet)}&body=${encodeURIComponent(corps)}`;
});
