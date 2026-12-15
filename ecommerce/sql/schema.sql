CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER CHECK (note BETWEEN 1 AND 5),
    photo TEXT,
    categorie_id INTEGER NOT NULL REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Veste classique pour le printemps.', 5, 'men-01.jpg', 1),
('Air Force 1 X', 90.00, 'Sneakers confortables au quotidien.', 4, 'men-02.jpg', 1),
('Love Nana ''20', 150.00, 'Modèle édition 2020.', 5, 'men-03.jpg', 1),
('New Green Jacket', 75.00, 'Veste verte, nouvelle collection.', 4, 'women-01.jpg', 2),
('Classic Dress', 45.00, 'Robe élégante et intemporelle.', 5, 'women-02.jpg', 2),
('Spring Collection', 130.00, 'Pièces de la collection printemps.', 4, 'women-03.jpg', 2),
('School Collection', 80.00, 'Tenue pratique pour l''école.', 5, 'kid-01.jpg', 3),
('Summer Cap', 12.00, 'Casquette légère pour l''été.', 4, 'kid-02.jpg', 3),
('Classic Kid', 30.00, 'Vêtement enfant classique.', 5, 'kid-03.jpg', 3);