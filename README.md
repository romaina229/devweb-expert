# DEVWEB EXPERT — Travaux pratiques et progression

## Présentation

Ce dépôt regroupe les activités pratiques, exercices, projets et livrables réalisés dans le cadre de la formation **DevWeb Expert**.

Il constitue un espace de suivi et d'archivage des travaux effectués chaque semaine, permettant de conserver une trace de la progression et des compétences acquises tout au long de la formation.

## Organisation du dépôt

Les travaux sont classés par semaine afin de faciliter leur consultation et leur suivi.

| Répertoire | Contenu |
|---|---|
| `semaine-1/` | Activités et livrables de la première semaine. |
| `semaine-2/` | Activités et livrables de la deuxième semaine. |
| `semaine-3/` | Activités et livrables de la troisième semaine. |
| `semaine-4/` | Activités et livrables de la quatrième semaine. |
| `semaine-5/` | À compléter au fil de la formation. |

## Semaine 3 — Conteneurisation et livraison continue

**Thème :** Emballer et livrer une application avec Docker.

Cette activité porte sur la conteneurisation d'une application PHP et la mise en pratique des principaux outils de l'écosystème Docker.

Les travaux réalisés comprennent notamment :

- Installation et vérification de Docker sous Windows.
- Manipulation des images et des conteneurs.
- Création d'un Dockerfile pour une application PHP.
- Construction et gestion des versions d'images Docker.
- Utilisation des Bind Mounts.
- Déploiement avec Docker Compose.
- Publication des images sur Docker Hub.
- Mise en œuvre d'un rollback vers une version antérieure.
- Rédaction de la documentation technique et constitution des preuves de réalisation.

**Livrable :** `semaine-3/docker-tp-php/`

## Semaine 4 — Passer à l’échelle : Kubernetes et Infrastructure as Code

**Thème :** Orchestrer une application conteneurisée et décrire son infrastructure sous forme de code.

Cette activité porte sur le déploiement et l'exploitation d'un serveur Nginx sur un cluster Kubernetes local (Minikube, driver Docker) sous Windows, puis sur son automatisation avec Helm et la gestion de ressources avec Terraform.

Les travaux réalisés comprennent notamment :

- Installation de Minikube, Helm et Terraform, et vérification de `kubectl`.
- Création et diagnostic d'un cluster local.
- Déploiement déclaratif avec un Namespace, un Deployment et un Service.
- Configuration des ressources (`requests`, `limits`) et des sondes (`readinessProbe`, `livenessProbe`).
- Accès à l'application par `port-forward`.
- Mise à l'échelle et observation du self-healing.
- Rolling update et rollback.
- Diagnostic d'une panne d'image avec `get`, `describe`, `logs` et les événements.
- Consultation des métriques et du Dashboard Kubernetes.
- Déploiement, mise à jour et rollback d'une release Helm.
- Création et destruction d'un namespace avec Terraform.
- Rédaction d'un runbook de dépannage et constitution des preuves de réalisation.

**Livrable :** `semaine-4/activite-s4/`

## Objectifs du dépôt

- Centraliser les travaux de la formation.
- Conserver les différentes versions des livrables.
- Documenter les apprentissages et les réalisations.
- Faciliter le suivi de la progression technique.
- Constituer un portfolio de projets pratiques.

## Technologies et outils

Les technologies et outils utilisés évoluent selon les activités de la formation. Ils peuvent notamment inclure :

- Git et GitHub
- Docker et Docker Compose
- Kubernetes, Minikube et kubectl
- Helm et Terraform
- PHP et Apache
- PowerShell
- Les outils de développement web et DevOps

## Évolution

Ce dépôt sera enrichi progressivement au fil des semaines de formation.

Chaque nouvelle activité disposera de son propre répertoire contenant les fichiers sources, la documentation et les preuves nécessaires.