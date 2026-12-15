-- Comptes MySQL restreints de Budget Perso (moindre privilège).
--
-- À exécuter UNE fois, avec un compte administrateur (root), après avoir créé la base `budget_perso`.
-- Remplacer les deux mots de passe `CHANGE_ME_...` avant l'exécution, puis NE PAS commiter la version modifiée.
-- Procédure complète : setup.md, section « Comptes MySQL restreints ».

-- 1. Compte de l'API : lit et écrit les données, ne peut pas modifier la structure des tables.
CREATE USER IF NOT EXISTS 'budget_app'@'localhost' IDENTIFIED BY 'CHANGE_ME_APP';
CREATE USER IF NOT EXISTS 'budget_app'@'127.0.0.1' IDENTIFIED BY 'CHANGE_ME_APP';
GRANT SELECT, INSERT, UPDATE, DELETE ON budget_perso.* TO 'budget_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON budget_perso.* TO 'budget_app'@'127.0.0.1';

-- 2. Compte des migrations : crée et modifie les tables, sur cette base seulement.
CREATE USER IF NOT EXISTS 'budget_migrate'@'localhost' IDENTIFIED BY 'CHANGE_ME_MIGRATE';
CREATE USER IF NOT EXISTS 'budget_migrate'@'127.0.0.1' IDENTIFIED BY 'CHANGE_ME_MIGRATE';
GRANT ALL PRIVILEGES ON budget_perso.* TO 'budget_migrate'@'localhost';
GRANT ALL PRIVILEGES ON budget_perso.* TO 'budget_migrate'@'127.0.0.1';

FLUSH PRIVILEGES;

-- Vérification : les droits de chaque compte.
-- SHOW GRANTS FOR 'budget_app'@'127.0.0.1';
-- SHOW GRANTS FOR 'budget_migrate'@'127.0.0.1';
--
-- Les deux adresses (`localhost` et `127.0.0.1`) sont créées car MySQL les distingue :
-- `DB_HOST=127.0.0.1` dans le .env se connecte selon le cas avec l'une ou l'autre.
