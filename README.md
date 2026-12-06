# SIGSAS

**Système informatisé de gestion et de suivi des aires de santé au niveau de la Zone de Santé**

SIGSAS est une application web PHP/MySQL destinée à centraliser le suivi des aires de santé, la transmission des rapports agrégés et leur validation au niveau des Zones de Santé.

## Fonctionnalités de cette première version

- Authentification avec mots de passe hachés et sessions PHP.
- Gestion de plusieurs Zones de Santé et de leurs aires.
- Gestion des comptes et des rôles : administrateur, coordonnateur de Zone, agent d'aire et lecteur.
- Saisie de rapports sanitaires agrégés par période et par aire.
- Validation ou rejet des rapports par les profils habilités.
- Tableau de bord, suivi des rapports en attente et journal d'audit.
- Fréquence de rapport configurable par Zone de Santé.
- Interface responsive et mode PWA avec mise en file locale des formulaires de rapport lorsqu'une connexion est indisponible.

> Version de démonstration académique. Les données sont agrégées ; n'enregistrez pas de noms de patients ni d'informations directement identifiantes. Avant un déploiement réel dans une Zone de Santé, faire réaliser un audit de sécurité, valider les indicateurs et les circuits de rapport par les responsables sanitaires, configurer HTTPS, les sauvegardes et les contrôles d'accès.

## Technologies

- PHP 8.1 ou supérieur
- MySQL 8 / MariaDB 10.4 ou supérieur
- HTML5, CSS3 et JavaScript
- Apache (environnement de développement XAMPP)

## Installation rapide

1. Copier le dossier du projet dans C:\xampp\htdocs\sigsas.
2. Démarrer Apache et MySQL depuis le panneau XAMPP.
3. Créer une base sigsas, puis importer database/schema.sql dans phpMyAdmin.
4. Copier config/database.example.php vers config/database.php, puis adapter les paramètres MySQL.
5. Ouvrir http://localhost/sigsas/public/install.php et créer le premier compte administrateur.
6. Supprimer public/install.php après la création du compte.
7. Ouvrir http://localhost/sigsas/public/ et se connecter.

Les étapes complètes se trouvent dans docs/deploiement-xampp.md.

## Structure

~~~text
app/                  Fonctions communes, sessions et sécurité
config/               Configuration locale (non versionnée)
database/             Schéma SQL
docs/                 Documentation technique et utilisateur
public/               Point d'entrée web, formulaires et ressources PWA
~~~

## Sécurité

- password_hash() avec PASSWORD_DEFAULT et password_verify().
- Régénération de l'identifiant de session après connexion.
- Cookies de session HttpOnly et SameSite.
- Requêtes SQL préparées via PDO.
- Jeton CSRF sur les formulaires.
- Contrôle d'accès par rôle et périmètre Zone/Aire.
- Journalisation des opérations importantes.
- Le fichier config/database.php et les secrets locaux ne doivent jamais être commités.

## Limites connues de la version initiale

Cette version fournit une base démontrable et extensible. Les formulaires de rapport peuvent être mis en attente sur le navigateur lorsqu'il est hors ligne ; leur transmission au serveur exige une reconnexion et une session valide. La synchronisation multi-appareils, les exports normalisés, les notifications et les tableaux de bord épidémiologiques avancés sont des évolutions à planifier avec les utilisateurs sanitaires.

## Licence

Projet académique SIGSAS. Ajouter une licence explicite avant toute réutilisation ou distribution publique.
