# Retour d'expérience — Activité DevOps Semaine 3

## 1. Introduction

Dans le cadre de la troisième semaine de la formation DevOps, j'ai réalisé une activité pratique portant sur la conteneurisation d'une application PHP avec Docker et sur sa livraison à travers un registre d'images.

Cette activité m'a permis de mettre en pratique les notions abordées pendant le cours et de découvrir les différentes étapes nécessaires pour préparer une application à son déploiement.

## 2. Compétences développées

Au cours de cette activité, j'ai développé plusieurs compétences techniques.

### 2.1. Installation et utilisation de Docker

J'ai appris à vérifier l'installation de Docker sous Windows et à utiliser PowerShell pour exécuter les commandes Docker.

J'ai notamment appris à :

- Vérifier la version de Docker.
- Vérifier le fonctionnement du moteur Docker.
- Télécharger et exécuter une image.
- Créer, démarrer, arrêter et supprimer des conteneurs.

### 2.2. Construction d'une image Docker

La création du Dockerfile m'a permis de comprendre comment préparer un environnement d'exécution pour une application.

J'ai appris à :

- Définir une image de base.
- Installer ou utiliser les composants nécessaires à l'application.
- Copier les fichiers de l'application dans l'image.
- Définir les paramètres d'exécution.
- Construire une image avec une commande Docker.

### 2.3. Gestion des versions

La construction des versions 1.0.0 et 1.1.0 m'a permis de comprendre l'intérêt du versionnement des images Docker.

Chaque version peut être identifiée par un tag, ce qui facilite son utilisation et sa gestion.

### 2.4. Utilisation des volumes

Le test du Bind Mount m'a permis de comprendre comment partager un répertoire entre la machine hôte et un conteneur.

Cette fonctionnalité est particulièrement utile pendant le développement, car elle permet de travailler sur les fichiers de l'application sans devoir reconstruire systématiquement l'image.

### 2.5. Déploiement avec Docker Compose

L'utilisation de Docker Compose m'a permis de comprendre comment centraliser la configuration d'un service dans un fichier YAML.

J'ai appris à démarrer, arrêter, consulter et reconstruire un service à partir de cette configuration.

### 2.6. Publication sur Docker Hub

La publication des images m'a permis de comprendre le rôle d'un registre d'images.

Docker Hub permet de stocker les images construites localement et de les rendre accessibles pour leur récupération sur d'autres environnements.

### 2.7. Gestion du rollback

La réalisation du rollback m'a permis de comprendre qu'il est possible de revenir à une version antérieure d'une application en sélectionnant le tag correspondant.

Cette opération est importante lorsqu'une nouvelle version présente un problème ou ne répond pas aux attentes.

## 3. Difficultés et solutions

La réalisation de cette activité m'a également permis de mieux comprendre certaines difficultés techniques liées à la conteneurisation.

| Difficultés rencontrées ou points de vigilance | Solutions et enseignements |
|---|---|
| Vérification du fonctionnement de Docker sous Windows | Vérifier que Docker Desktop est démarré et que le moteur Docker est accessible. |
| Compréhension de la construction d'une image | Respecter les instructions du Dockerfile et vérifier le résultat avec `docker images`. |
| Gestion des ports | Vérifier que le port choisi sur la machine hôte n'est pas déjà utilisé. |
| Gestion des versions | Utiliser des tags distincts pour identifier les différentes images. |
| Configuration de Docker Compose | Vérifier les variables d'environnement et la configuration du fichier YAML. |
| Publication des images | Se connecter à Docker Hub, associer les bons tags et vérifier la publication. |
| Retour à une version précédente | Sélectionner le bon tag et recréer le service pour appliquer le changement. |

## 4. Apports de l'activité

Cette activité m'a permis de mieux comprendre l'intérêt de Docker dans un processus DevOps.

J'ai notamment retenu que :

- La conteneurisation facilite le déploiement d'une application dans différents environnements.
- Une image Docker permet de regrouper l'application et les éléments nécessaires à son exécution.
- Les tags facilitent l'identification et la gestion des versions.
- Docker Compose simplifie la gestion des services.
- Un registre comme Docker Hub facilite le partage et la distribution des images.
- Le rollback constitue une mesure utile pour limiter les conséquences d'un déploiement problématique.

## 5. Améliorations possibles

Pour aller plus loin, plusieurs améliorations pourraient être apportées au projet :

- Automatiser la construction des images à chaque modification du code.
- Mettre en place un pipeline CI/CD avec GitHub Actions.
- Ajouter des tests automatisés avant la publication d'une nouvelle version.
- Améliorer la sécurisation des images et des variables d'environnement.
- Mettre en place une stratégie de surveillance et de journalisation de l'application.

## 6. Conclusion

Cette activité a été une étape importante dans mon apprentissage des pratiques DevOps.

Elle m'a permis de passer de la compréhension théorique de Docker à sa mise en pratique, depuis la construction d'une image jusqu'à sa publication et son déploiement.

J'ai également compris l'importance de la gestion des versions et du rollback pour assurer une meilleure continuité de service.

Les connaissances acquises constituent une base pour aborder les prochaines étapes de la formation, notamment l'automatisation des tests, la livraison continue et le déploiement automatisé.