# Activité n°4 : Orchestration et Infrastructure as Code

| Cours DevOps | Auteur | Tuteur |
|---|---|---|
| **Semaine 4 — Passer à l’échelle** : Kubernetes et Infrastructure as Code | Romain A. | Chafik Aloulou, Ph.D |

## 1. Objectif

Déployer Nginx sur un cluster Kubernetes local (Minikube), l'exploiter, puis automatiser avec Helm et Terraform.

## 2. Environnement

| Élément | Valeur |
|---|---|
| Système | Windows 11 Pro 21H2, environ 8 Go de RAM |
| Docker Desktop | Conteneurs Linux (noyau linuxkit) |
| kubectl (client) | v1.36.1 |
| Minikube | v1.39.0 |
| Kubernetes (cluster) | v1.37.0 |
| Helm | v4.3.3 |
| Terraform | v1.17.3 |

**Adaptations :** outils et données sur le disque D (manque d'espace sur C). Mémoire du cluster réduite de 4096 à 3072 Mo, adaptée aux 8 Go du poste.

## 3. Structure du dossier

```
activite-s4/
  namespace.yaml
  k8s/         nginx-deployment.yaml, nginx-service.yaml
  helm/        chart Helm
  terraform/   main.tf
  captures/
  README.md
```

## 4. Procédure

### 4.1 Démarrer le cluster

```powershell
minikube start --driver=docker --cpus=2 --memory=3072
minikube status
kubectl get nodes
kubectl get pods -n kube-system
```

### 4.2 Créer le namespace

```powershell
kubectl apply -f namespace.yaml
kubectl config set-context --current --namespace=devops-s4
```

### 4.3 Déployer et exposer Nginx

```powershell
kubectl apply -f k8s\nginx-deployment.yaml
kubectl apply -f k8s\nginx-service.yaml
kubectl get deployment,replicaset,pods,service,endpoints -n devops-s4
```

Le manifeste définit des `requests`, des `limits`, une `readinessProbe` et une `livenessProbe`.

### 4.4 Accéder à l'application

```powershell
kubectl port-forward service/nginx-service 8080:80 -n devops-s4
```

Puis ouvrir http://localhost:8080.

### 4.5 Scaling et self-healing

```powershell
kubectl scale deployment nginx-deployment --replicas=4 -n devops-s4
kubectl delete pod <nom-du-pod> -n devops-s4
kubectl get pods -n devops-s4
```

Après la suppression, le ReplicaSet crée un nouveau Pod pour revenir aux 4 réplicas demandés.

### 4.6 Mise à jour et rollback

```powershell
kubectl set image deployment/nginx-deployment nginx=nginx:1.27-alpine -n devops-s4
kubectl rollout status deployment/nginx-deployment -n devops-s4
kubectl rollout history deployment/nginx-deployment -n devops-s4
kubectl rollout undo deployment/nginx-deployment -n devops-s4
```

### 4.7 Diagnostic et métriques

```powershell
kubectl get all -n devops-s4
kubectl describe pod <nom-du-pod> -n devops-s4
kubectl logs <nom-du-pod> -n devops-s4
kubectl get events -n devops-s4 --sort-by=.lastTimestamp
minikube addons enable metrics-server
kubectl top nodes
kubectl top pods -n devops-s4
minikube dashboard
```

### 4.8 Helm

```powershell
helm lint helm/nginx-app
helm upgrade --install nginx-release helm/nginx-app -n devops-s4 --create-namespace
helm upgrade nginx-release helm/nginx-app -n devops-s4 --set image.tag=1.27-alpine
helm rollback nginx-release 1 -n devops-s4
helm history nginx-release -n devops-s4
```

### 4.9 Terraform (dossier `terraform`)

```powershell
terraform init
terraform validate
terraform plan -out=tfplan
terraform apply tfplan
terraform plan -destroy
terraform destroy
```

### 4.10 Nettoyage

```powershell
helm uninstall nginx-release -n devops-s4
kubectl delete -f k8s\nginx-service.yaml
kubectl delete -f k8s\nginx-deployment.yaml
kubectl delete -f namespace.yaml
minikube stop
```

## 5. Captures

| Fichier | Contenu |
|---|---|
| C1_cluster.png | Cluster opérationnel |
| C2a_navigateur.png | Page Welcome to nginx |
| C2b_portforward.png | Connexion reçue par le port-forward |
| C2c_pods.png | Deux Pods prêts |
| C_A8a_scaling.png | Passage à 4 Pods |
| C_A8b_selfhealing.png | Remplacement d'un Pod supprimé |
| C_A9a_update.png, C_A9b_rollback.png | Mise à jour et rollback |
| C_A10a_panne.png, C_A10b_reparation.png | Panne contrôlée et réparation |
| C3a_workloads.png, C3b_services.png, C3c_metriques.png | Dashboard et métriques |
| C_A12_helm.png | Release et historique Helm |
| C_A13a_plan.png, C_A13b_apply.png | Plan et application Terraform |
| C_A14a_plan_destroy.png, C_A14b_destroy.png | Destruction Terraform |
| C_A15_nettoyage.png | Nettoyage des ressources |

## 6. Runbook (dépannage)

| Symptôme | Diagnostic | Solution |
|---|---|---|
| `MK_USAGE` : mémoire Docker insuffisante (1963 Mo) | `docker info --format "{{.MemTotal}}"` | Augmenter RAM limit dans Docker Desktop (Settings, Resources), puis relancer avec 3072 Mo |
| `.wslconfig` sans effet | `docker info --format "{{.KernelVersion}}"` affiche `linuxkit` | Régler la mémoire dans Docker Desktop |
| winget refuse l'installation en mode administrateur | Message sur l'étendue utilisateur | Ouvrir PowerShell sans droits administrateur |
| `ImagePullBackOff` ou `ErrImagePull` | `kubectl describe pod` (section Events) | Corriger le nom ou le tag, ou `kubectl rollout undo` |
| Pod `Pending` | `kubectl describe pod` et événements | Vérifier les ressources et l'état du nœud |
| `CrashLoopBackOff` | `kubectl logs`, puis `kubectl logs --previous` | Corriger l'application ou les probes |
| Service sans endpoints | `kubectl get pods --show-labels` | Aligner le `selector` sur les labels |
| Port-forward interrompu | Terminal fermé ou Pod remplacé | Relancer la commande |
| Terraform ne contacte pas le cluster | `kubectl config current-context` | Vérifier `config_path` et `config_context` |

## 7. Retour d'expérience

- **Difficultés :** la mémoire allouée à Docker (environ 2 Go) était insuffisante, et `.wslconfig` restait sans effet car le noyau était `linuxkit`. La limite a été réglée dans Docker Desktop.
- **Apprentissages :** Kubernetes rétablit le nombre de Pods déclaré ; le rolling update garde des Pods disponibles pendant une image défectueuse ; le rollback restaure la version précédente.
- **Comparaison :** les manifestes décrivent chaque ressource, Helm les paramètre et versionne les releases, Terraform suit ce qu'il a créé dans un fichier d'état.
- **Amélioration :** reporter dans les manifestes tout changement fait avec `kubectl set image` ou `kubectl scale`, pour que le dépôt reste la source de vérité.

## 8. Sécurité

Aucun secret ni kubeconfig n'est remis. L'archive exclut `.terraform`, `tfplan` et les fichiers d'état.
