// Chargé avant l'affichage pour éviter un flash de couleur
(function () {
  var racine = document.documentElement, choix = null;
  racine.classList.add('js');
  try { choix = localStorage.getItem('theme'); } catch (e) {}
  if (choix !== 'sombre' && choix !== 'clair') {
    choix = matchMedia('(prefers-color-scheme: dark)').matches ? 'sombre' : 'clair';
  }
  racine.dataset.theme = choix;
})();
