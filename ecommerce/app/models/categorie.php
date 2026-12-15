<?php

function liste_categories(): array
{
    return Flight::db()
        ->query('SELECT id, nom FROM categorie ORDER BY id')
        ->fetchAll();
}

function categorie_par_id(int $id): ?array
{
    $stmt = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}