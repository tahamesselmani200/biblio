# Biblio - Application de Gestion de Bibliothèque

## Description

Biblio est une application web développée avec Symfony permettant de gérer une bibliothèque.  
Elle permet la gestion des livres, des utilisateurs et des réservations.

## Fonctionnalités

- Inscription et authentification des utilisateurs
- Gestion du profil utilisateur
- Ajout, modification et suppression de livres (administrateur)
- Téléchargement d’images de couverture
- Réservation de livres
- Consultation des réservations personnelles

## Architecture du Projet

Backend :
- src/Controller : Contrôleurs principaux
- src/Entity : Entités (Book, User, Reservation)
- src/Repository : Gestion des requêtes vers la base de données
- src/Form : Formulaires Symfony
- src/Security : Gestion de l’authentification

Frontend :
- templates : Vues Twig
- public/uploads/covers : Images des livres

## Technologies Utilisées

- PHP 8
- Symfony
- Doctrine ORM
- Twig
- MySQL
- XAMPP

## Installation

1. Cloner le projet :

git clone https://github.com/tahamesselman/biblio.git  
cd biblio

2. Installer les dépendances :

composer install

3. Configurer la base de données dans le fichier .env :

DATABASE_URL="mysql://root:@127.0.0.1:3306/biblio"

4. Créer la base de données :

php bin/console doctrine:database:create  
php bin/console doctrine:migrations:migrate  

5. Lancer le serveur :

symfony server:start  

ou  

php -S localhost:8000 -t public

Accéder à l’application via :  
http://localhost:8000

## Auteur

Taha Messelmani  
https://github.com/tahamesselman

## Licence

Projet académique.
