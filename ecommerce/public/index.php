<?php
ini_set('display_errors', 1);
// public/index.php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page(string $vue, array $donnees = [])
{
    $categories = liste_categories();

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Boutique']);
}

Flight::route('/', function () {
    Flight::render('home', ['titre' => 'Accueil']);
});
Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = categorie_par_id((int) $id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }

    $produits = produits_par_categorie((int) $id);
    page('produits', ['titre' => $categorie['nom'], 'produits' => $produits]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit((int) $id);
    if (!$produit) {
        Flight::notFound();
        return;
    }

    page('fiche', ['titre' => $produit['nom'], 'produit' => $produit]);
});
Flight::start();