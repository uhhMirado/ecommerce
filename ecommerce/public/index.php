<?php
// public/index.php
ini_set('display_errors', 1); // à retirer une fois le TD terminé
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Rendu du site public : header + contenu + footer dans le layout
function page(string $vue, array $donnees = [])
{
    $categories = liste_categories();

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Boutique']);
}

// Rendu du backoffice : contenu dans le layout admin
function admin_page(string $vue, array $donnees = [])
{
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('admin/layout', ['titre' => $donnees['titre'] ?? 'Administration']);
}

// Site public
Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $produits = produits_par_categorie($id);
    page('produits', ['produits' => $produits]);
});

<<<<<<< Updated upstream
Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit((int) $id);
    if (!$produit) {
        Flight::notFound();
        return;
    }

    page('fiche', ['titre' => $produit['nom'], 'produit' => $produit]);
});
=======
// Backoffice
Flight::route('/admin/produits', function () {
    $produits = tous_les_produits_admin();
    admin_page('admin/produits_liste', ['titre' => 'Produits', 'produits' => $produits]);
});

Flight::route('/admin/produits/ajout', function () {
    admin_page('admin/produit_form', [
        'titre' => 'Ajouter un produit',
        'produit' => [],
        'categories' => liste_categories(),
    ]);
});

Flight::route('POST /admin/produits/ajout', function () {
    $d = Flight::request()->data->getData();
    $photo = enregistrer_photo($_FILES['photo'] ?? ['error' => UPLOAD_ERR_NO_FILE]);

    creer_produit($d, $photo);

    Flight::redirect('/admin/produits');
});

>>>>>>> Stashed changes
Flight::start();