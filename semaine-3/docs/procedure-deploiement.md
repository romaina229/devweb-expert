# Procédure de construction et de déploiement

## 1. Objet du document

Ce document présente la procédure technique suivie pour construire, exécuter, publier et déployer l'application PHP avec Docker et Docker Compose.

Il décrit également la procédure permettant de revenir à une version précédente de l'application.

## 2. Prérequis

Avant de commencer, les éléments suivants doivent être disponibles :

- Un ordinateur sous Windows.
- Docker Desktop installé et démarré.
- PowerShell.
- Un compte Docker Hub.
- Les fichiers sources de l'application PHP.

## 3. Accéder au répertoire du projet

Ouvrir PowerShell et exécuter :

```powershell
Set-Location D:\docker-tp-php
```

Vérifier que les fichiers sont présents :

```powershell
Get-ChildItem
```

## 4. Vérifier l'environnement Docker

Vérifier la version de Docker :

```powershell
docker --version
```

Vérifier le fonctionnement du moteur Docker :

```powershell
docker version
```

Exécuter le conteneur de test :

```powershell
docker run --rm hello-world
```

L'affichage du message de confirmation indique que Docker fonctionne correctement.

## 5. Construire l'image de la version 1.0.0

Construire l'image à partir du Dockerfile présent dans le répertoire courant :

```powershell
docker build -t mon-app-php:1.0.0 .
```

Vérifier que l'image a été créée :

```powershell
docker images
```

Exécuter l'application :

```powershell
docker run -d --name mon-app-php-100 -p 8080:80 mon-app-php:1.0.0
```

Vérifier le conteneur :

```powershell
docker ps
```

Tester les pages de l'application dans un navigateur :

- `http://localhost:8080`
- `http://localhost:8080/info.php`
- `http://localhost:8080/health.php`

Si le port 8080 est déjà utilisé, employer le port configuré dans le projet.

## 6. Tester le Bind Mount

Le Bind Mount permet de relier un dossier de la machine hôte à un dossier du conteneur.

Cette fonctionnalité facilite le développement, car les modifications effectuées sur les fichiers locaux peuvent être visibles dans le conteneur sans reconstruire l'image, lorsque le montage concerne les fichiers de l'application.

Exemple de commande, à adapter au chemin et au nom du conteneur utilisés :

```powershell
docker run -d --name php-bind -p 8081:80 -v "${PWD}:/var/www/html" php:8.2-apache
```

Tester ensuite l'application sur :

`http://localhost:8081`

## 7. Construire la version 1.1.0

Après la mise à jour des fichiers de l'application, construire la nouvelle image :

```powershell
docker build -t mon-app-php:1.1.0 .
```

Vérifier les deux versions :

```powershell
docker images
```

Exécuter la nouvelle version sur un port disponible, si nécessaire :

```powershell
docker run -d --name mon-app-php-110 -p 8082:80 mon-app-php:1.1.0
```

Tester l'application sur :

`http://localhost:8082`

## 8. Déployer avec Docker Compose

Créer le fichier `.env` à partir du modèle fourni :

```powershell
Copy-Item .env.example .env
```

Vérifier et adapter les variables dans `.env`, notamment la version de l'image et les informations nécessaires au déploiement.

Démarrer l'application :

```powershell
docker compose up -d --build
```

Vérifier l'état du service :

```powershell
docker compose ps
```

Afficher les journaux :

```powershell
docker compose logs
```

Afficher les images utilisées :

```powershell
docker compose images
```

Tester l'application dans le navigateur avec le port défini dans `compose.yaml`.

## 9. Publier les images sur Docker Hub

Se connecter à Docker Hub :

```powershell
docker login
```

Remplacer `VOTRE_UTILISATEUR` par le nom réel du compte Docker Hub.

Associer les images locales au dépôt distant :

```powershell
docker tag mon-app-php:1.0.0 VOTRE_UTILISATEUR/mon-app-php:1.0.0
docker tag mon-app-php:1.1.0 VOTRE_UTILISATEUR/mon-app-php:1.1.0
```

Publier les deux versions :

```powershell
docker push VOTRE_UTILISATEUR/mon-app-php:1.0.0
docker push VOTRE_UTILISATEUR/mon-app-php:1.1.0
```

Vérifier leur présence dans le dépôt Docker Hub.

## 10. Effectuer un rollback vers la version 1.0.0

Le rollback consiste à revenir à une version précédente de l'application lorsqu'une nouvelle version doit être remplacée.

Modifier la variable `APP_VERSION` dans le fichier `.env` pour sélectionner :

```env
APP_VERSION=1.0.0
```

Si le déploiement utilise les images publiées sur Docker Hub, récupérer la version demandée :

```powershell
docker compose pull
```

Recréer le service avec la version sélectionnée :

```powershell
docker compose up -d --force-recreate
```

Vérifier le déploiement :

```powershell
docker compose ps
docker compose images
```

Tester l'application dans le navigateur.

La vérification de l'image réellement utilisée peut être effectuée avec :

```powershell
$cid = docker compose ps -q web
docker inspect $cid --format '{{.Config.Image}}'
```

Cette dernière commande suppose que le service Compose s'appelle `web`. Si son nom est différent, remplacer `web` par le nom réel du service.

## 11. Nettoyage des ressources

Pour arrêter les services gérés par Docker Compose :

```powershell
docker compose down
```

Pour arrêter et supprimer un conteneur lancé séparément :

```powershell
docker stop mon-app-php-100
docker rm mon-app-php-100
```

Adapter les noms aux conteneurs effectivement créés.

## 12. Résultat attendu

À la fin de la procédure :

- Les images 1.0.0 et 1.1.0 sont construites.
- L'application PHP fonctionne dans un conteneur Docker.
- Le Bind Mount a été testé.
- Docker Compose permet de déployer l'application.
- Les images sont publiées sur Docker Hub.
- Le rollback vers la version 1.0.0 a été vérifié.

Les captures correspondantes sont disponibles dans le dossier `preuves/`.