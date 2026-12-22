# Projet DevOps : Conteneurisation d'une application PHP

## 1. Présentation du projet

Ce projet a été réalisé dans le cadre de l'activité pratique de la semaine 3 de la formation DevOps, consacrée à la conteneurisation et à la livraison continue.

L'objectif est de mettre en œuvre Docker afin de construire, exécuter, tester et publier une application PHP dans un environnement conteneurisé. Le projet permet également de gérer plusieurs versions de l'application et de réaliser un retour à une version antérieure (*rollback*).

## 2. Objectifs

Les principaux objectifs sont les suivants :

- Installer et vérifier l'environnement Docker sous Windows.
- Manipuler les commandes essentielles de Docker.
- Créer un Dockerfile pour conteneuriser une application PHP.
- Construire les images Docker des versions 1.0.0 et 1.1.0.
- Exécuter l'application dans un conteneur.
- Utiliser un volume de type Bind Mount.
- Déployer l'application avec Docker Compose.
- Publier les images sur Docker Hub.
- Effectuer un rollback vers une version antérieure.
- Documenter les opérations et fournir les preuves de réalisation.

## 3. Technologies utilisées

- **Système d'exploitation :** Windows
- **Terminal :** PowerShell
- **Conteneurisation :** Docker
- **Orchestration locale :** Docker Compose
- **Application :** PHP
- **Serveur web :** Apache
- **Registre d'images :** Docker Hub

## 4. Structure du projet

```text
docker-tp-php/
├── index.php
├── info.php
├── health.php
├── Dockerfile
├── .dockerignore
├── compose.yaml
├── .env.example
├── README.md
├── docs/
│   ├── procedure-deploiement.md
│   └── retour-experience.md
└── preuves/
    ├── 01-docker-windows.png
    ├── 02-image-1-0.png
    ├── 03-version-1-1.png
    ├── 04-registre.png
    └── 05-rollback.png
```

## 5. Description des fichiers principaux

| Fichier | Rôle |
|---|---|
| `index.php` | Page principale de l'application PHP. |
| `info.php` | Page permettant d'afficher des informations sur l'environnement PHP. |
| `health.php` | Point de contrôle permettant de vérifier l'état de santé de l'application. |
| `Dockerfile` | Instructions nécessaires à la construction de l'image Docker. |
| `.dockerignore` | Fichiers et dossiers exclus du contexte de construction. |
| `compose.yaml` | Configuration du déploiement avec Docker Compose. |
| `.env.example` | Exemple de variables d'environnement nécessaires au déploiement. |

## 6. Versions de l'application

Deux versions de l'image Docker sont utilisées dans le cadre du projet :

- **1.0.0 :** première version de l'application conteneurisée.
- **1.1.0 :** version mise à jour de l'application.

Les deux versions permettent de démontrer la gestion des versions d'images et la possibilité de revenir à une version antérieure.

## 7. Principales opérations réalisées

Les opérations effectuées comprennent :

1. Vérification de l'installation de Docker.
2. Manipulation des conteneurs et des images.
3. Création du Dockerfile.
4. Construction des images Docker.
5. Exécution et test de l'application PHP.
6. Mise en place d'un Bind Mount.
7. Configuration du déploiement avec Docker Compose.
8. Publication des images sur Docker Hub.
9. Déploiement d'une nouvelle version.
10. Retour à la version précédente par rollback.

Les commandes détaillées sont présentées dans le fichier `docs/procedure-deploiement.md`.

## 8. Vérification de l'application

Les pages suivantes permettent de vérifier le fonctionnement de l'application, selon la configuration du port :

- Page principale : `http://localhost:8080`
- Informations PHP : `http://localhost:8080/info.php`
- Vérification de santé : `http://localhost:8080/health.php`

## 9. Preuves de réalisation

Le dossier `preuves/` contient les captures d'écran permettant de vérifier les principales étapes du travail :

- Installation et fonctionnement de Docker.
- Construction de l'image 1.0.0.
- Construction et exécution de la version 1.1.0.
- Publication des images sur Docker Hub.
- Retour à la version 1.0.0.

## 10. Conclusion

Cette activité a permis de mettre en pratique les principes fondamentaux de la conteneurisation avec Docker. Elle a également permis de comprendre la construction et la publication des images, le déploiement avec Docker Compose, ainsi que la gestion des versions et le rollback.

Le projet constitue une première mise en pratique d'un processus de livraison et de déploiement d'une application dans un environnement DevOps.