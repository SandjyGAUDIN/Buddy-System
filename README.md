# SAE 3.01 - Web application developement for Buddy System project

## Auteurs
- Anonyme
- Gaudin Sandjy (gaud0055)
- Anonyme
- Anonyme

---

## Description
Le Buddy System est une plateforme de mentorat proposée par l’URCA, permettant aux étudiants internationaux
et locaux, ainsi qu’aux familles de Reims, de se rencontrer, d’échanger et d’organiser diverses activités grâce
à des fonctionnalités de profils, de recherche, de parrainage, de messagerie et d’événements.

---

## URL
Le site est accessible à l'adresse suivante : https://127.0.0.1:8000/

---

# Profil Administrateur
- email : root@example.com
- mot de passe : admin

# Profils d'essais
## Famille rémoise
- email : emilien@hotmail.fr
- mot de passe : Emilien3114

## Etudiant international
- email : adrien@gmail.com
- mot de passe : Adrien7869

## Etudiant Local
- email : sandjygaudin51@gmail.com
- mot de passe : Sandjy1234

---

## Installation / Configuration

### 1. Prérequis
- PHP >= 8.4 (compatible Symfony 6.x)
- Composer (gestionnaire de dépendances PHP)
- Symfony CLI (facilite la gestion du serveur local et des commandes Symfony)
- [Twig Cs Fixer](https://github.com/VincentLanglet/Twig-CS-Fixer)
- PhpStorm (optionnel mais recommandé)
- Git (optionnel, mais conseillé pour versionner le projet)

---

### 2. Installation des dépendances
Cloner le dépôt puis lancer la commande suivante dans le dossier du projet :
```bash
composer install
```
```bash
composer du
```

---

## Scripts
**Lancement du serveur web local**
```bash
composer start
```
**Exécute toutes les vérifications de code**
```bash
composer test
```
**Applique toutes les corrections de code**
```bash
composer fix
```
**Applique les tests fonctionnels et unitaires (Sorties, Événements, etc.)**
```bash
composer test:codeception
```

---

### Création de votre propre base de données
Modifiez d'abord l'URL de la base de données dans .env.local (utiliser le modèle du fichier par défaut .env en cas d'absence du fichier .env.local)
Changer l'URL de la BDD pour :
```yaml
DATABASE_URL="mysql://login:password@mysql:3306/nom_BDD?serverVersion=10.6.0-MariaDB&charset=utf8mb4"
```
Il est recommandé d'utiliser la version 10.6.0 de MariaDB pour éviter des erreurs de déprécation.
Cependant, il est toujours possible d'utiliser la version 10.2.25 proposée par les TP.

Exécuter ensuite ce script composer pour complètement implémenter la BDD
```bash
composer db
```

## Fonctionnalités principales :
- **Gestion des Sorties** : Création, modification et suppression de sorties par les étudiants.
- **Événements** : Planification d'événements par les familles. (Suppression/Modification/Ajouts).
- **Sécurité** : Système de rôles strict (Étudiant Local, International, Famille).
- **Messagerie/Membres** : Interaction entre les membres du programme.
- **Pays/étudiants** : Recherche d'étudiants par pays et parrainage possible par des étudiants locaux.

## Stack Technique : 
- **Framework** : Symfony 7 / PHP 8.4+
- **Base de données** : MariaDB / phpmyadmin
- **Frontend** : Twig, Bootstrap 5, JavaScript
- **Tests** : Codeception, Foundry (pour les factories)

## Architecture Spécifique
- **Messagerie** : Implémentée via une stratégie de **Polling Ajax** pour permettre une actualisation des messages sans rechargement de page.
- **Factories** : Utilisation de `ZenstruckFoundry` pour garantir un jeu de données de test (fixtures) réaliste et robuste.
- **Tests** : Couverture des tests fonctionnels avec Codeception pour valider les règles métier (ex: un étudiant ne peut pas modifier la sortie d'un autre).
