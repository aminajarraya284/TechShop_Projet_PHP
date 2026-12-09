// Chapitre AJAX : fetch + JSON + DOM. Aucun framework nécessaire.
const formulaire = document.getElementById('filtres');
const zone = document.getElementById('produits');
const message = document.getElementById('ajax-message');
let numeroRequete = 0;
// On utilise textContent (et non innerHTML) pour éviter d'injecter du HTML.
function ajouter(parent, balise, texte, classe = '') {
    const element = document.createElement(balise);
    element.textContent = texte;
    element.className = classe;
    parent.appendChild(element);
    return element;
}
async function rechercher() {
    const numero = ++numeroRequete;
    message.textContent = 'Recherche…';
    const q = document.getElementById('q').value;
    const cat = document.getElementById('cat').value;
    const url = 'index.php?controller=produit&action=recherche&q=' + encodeURIComponent(q) + '&cat=' + encodeURIComponent(cat);
    try {
        const response = await fetch(url); // Requête HTTP asynchrone.
        if (!response.ok) throw new Error('Erreur HTTP ' + response.status);
        const produits = await response.json(); // JSON -> tableau JavaScript.
        if (numero !== numeroRequete) return; // Ignore une réponse devenue ancienne.
        zone.replaceChildren();
        for (const p of produits) {
            const carte = ajouter(zone, 'article', '', 'product');
            ajouter(carte, 'span', p.categorie, 'tag');
            ajouter(carte, 'h3', p.designation);
            ajouter(carte, 'p', p.marque);
            ajouter(carte, 'strong', Number(p.prix).toLocaleString('fr-FR', {minimumFractionDigits:3,maximumFractionDigits:3}) + ' DT', 'price');
            ajouter(carte, 'p', Number(p.stock) > 0 ? p.stock + ' en stock' : 'Rupture de stock');
            const lien = ajouter(carte, 'a', 'Voir le produit', 'button');
            lien.href = 'index.php?controller=produit&action=detail&id=' + encodeURIComponent(p.id);
        }
        if (produits.length === 0) ajouter(zone, 'p', 'Aucun produit trouvé.');
        message.textContent = produits.length + ' produit(s) trouvé(s)';
    } catch (erreur) {
        if (numero === numeroRequete) message.textContent = 'Recherche impossible. Réessayez. ' + erreur.message;
    }
}
formulaire.addEventListener('submit', function (event) {
    event.preventDefault(); // Empêche le rechargement complet de la page.
    rechercher();
});
document.getElementById('cat').addEventListener('change', rechercher);
// Recherche au fur et à mesure, avec un petit délai pour limiter les requêtes.
let minuteur;
document.getElementById('q').addEventListener('input', function () {
    clearTimeout(minuteur); minuteur = setTimeout(rechercher, 250);
});
