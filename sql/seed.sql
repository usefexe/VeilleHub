INSERT INTO apprenants (nom, pernom, email) VALUES
('El Amrani', 'Youssef', 'youssef.elamrani@veillehub.ma'),
('Bennani', 'Salma', 'salma.bennani@veillehub.ma'),
('Tazi', 'Hamza', 'hamza.tazi@veillehub.ma'),
('Chraibi', 'Kenza', 'kenza.chraibi@veillehub.ma'),
('Idrissi', 'Omar', 'omar.idrissi@veillehub.ma'),
('Berrada', 'Meryem', 'meryem.berrada@veillehub.ma');

-- 2. Sujets (IT: PHP, MySQL, Docker, Git...)
INSERT INTO sujets (titre, description) VALUES
('Introduction à PHP 8', 'Nouveautés, typage strict et bonnes pratiques en PHP moderne.'),
('Conception de Base de Données MySQL', 'Normalisation, clés étrangères et contraintes d''intégrité.'),
('Docker pour les Développeurs', 'Création et gestion des conteneurs et des ports.'),
('Sécurité Web et SQL Injection', 'Prévention avec les requêtes préparées (PDO).'),
('Git et GitHub Workflow', 'Gestion des branches, pull requests et résolution de conflits.'),
('API REST avec PHP & JSON', 'Création d''endpoints CRUD simples et codes HTTP.');

INSERT INTO presentation (apprenant_id, sujet_id, date_presentation, note, feedback) VALUES
(1, 1, '2026-12-10', 16.50, 'Très bonne explication des nouveautés PHP 8.'),
(2, 2, '2026-12-12', 18.00, 'Excellente maîtrise des contraintes MySQL.'),
(3, 3, '2026-12-15', 14.00, 'Bon travail, à approfondir sur docker-compose.'),
(4, 4, '2026-12-17', 17.50, NULL),
(5, 5, '2026-12-22', NULL, NULL),
(6, 6, '2026-12-24', NULL, NULL),
(1, 3, '2026-12-26', NULL, NULL);




INSERT INTO formateurs (nom, pernom, email) VALUES
('El Fassi', 'Karim', 'karim.elfassi@veillehub.ma'),
('Bensouda', 'Nadia', 'nadia.bensouda@veillehub.ma'),
('Alaoui', 'Tariq', 'tariq.alaoui@veillehub.ma'),
('Kabbaj', 'Samira', 'samira.kabbaj@veillehub.ma');
