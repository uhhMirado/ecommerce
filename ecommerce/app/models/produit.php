<?php
// app/models/produit.php

function produits_par_categorie(int $idCategorie): array
{
    $stmt = Flight::db()->prepare(
        'SELECT id, nom, prix, note, photo
         FROM produit
         WHERE categorie_id = :cat
         ORDER BY id'
    );
    $stmt->execute([':cat' => $idCategorie]);
    return $stmt->fetchAll();
}
