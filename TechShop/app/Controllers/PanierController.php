<?php
class PanierController extends Controller {
    public function index(): void {
        $panier = new Panier(); $lignes = $panier->lignes();
        $this->render('panier',['titre'=>'Mon panier','lignes'=>$lignes,'total'=>$panier->total($lignes)]);
    }
    public function ajouter(): void {
        verifierPost();
        $id = entier($_POST,'id'); $qte = entier($_POST,'quantite');
        $p = (new ProduitModel())->find($id); $panier = new Panier();
        if (!$p || !$p['disponible'] || $qte < 1 || $qte + $panier->quantite($id) > $p['stock']) flash('Quantité indisponible.');
        else { $panier->ajouter($id,$qte); flash('Produit ajouté au panier.'); }
        redirect('controller=panier');
    }
    public function modifier(): void {
        verifierPost(); $id = entier($_POST,'id'); $qte = filter_var($_POST['quantite'] ?? null,FILTER_VALIDATE_INT);
        $panier = new Panier(); $p = (new ProduitModel())->find($id);
        if ($qte !== false && $qte === 0) $panier->modifier($id,0);
        elseif ($p && $p['disponible'] && $qte !== false && $qte > 0 && $qte <= $p['stock']) $panier->modifier($id,$qte);
        else flash('Quantité invalide ou stock insuffisant.');
        redirect('controller=panier');
    }
    public function vider(): void { verifierPost(); (new Panier())->vider(); redirect('controller=panier'); }
}
