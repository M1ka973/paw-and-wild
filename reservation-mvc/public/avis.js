// Flèches et compteur du carrousel des avis
const liste = document.getElementById('avis-liste');

if (liste) {
  const precedent = document.getElementById('avis-precedent');
  const suivant = document.getElementById('avis-suivant');
  const compteur = document.getElementById('avis-compteur');
  const espace = 24; // espace entre deux cartes, comme dans le CSS

  function mettreAJour() {
    const largeur = liste.clientWidth + espace;
    const total = Math.ceil((liste.scrollWidth + espace) / largeur - 0.05);
    const fin = liste.scrollLeft + liste.clientWidth >= liste.scrollWidth - 2;
    const page = fin ? total : Math.ceil(liste.scrollLeft / largeur - 0.05) + 1;

    compteur.textContent = page + ' / ' + total;
    precedent.disabled = liste.scrollLeft <= 2;
    suivant.disabled = fin;
    // Les flèches sont inutiles s'il n'y a qu'une page
    precedent.parentElement.hidden = total <= 1;
  }

  function defiler(sens) {
    liste.scrollBy({ left: sens * (liste.clientWidth + espace), behavior: 'smooth' });
  }

  precedent.addEventListener('click', () => defiler(-1));
  suivant.addEventListener('click', () => defiler(1));
  liste.addEventListener('scroll', mettreAJour);
  window.addEventListener('resize', mettreAJour);
  mettreAJour();
}
