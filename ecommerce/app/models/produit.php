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
function fiche_produit(int $id): ?array
{
    $stmt = Flight::db()->prepare(
        'SELECT p.id, p.nom, p.prix, p.description, p.note, p.photo,
                p.categorie_id, c.nom AS categorie
         FROM produit p
         JOIN categorie c ON c.id = p.categorie_id
         WHERE p.id = :id'
    );
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}
