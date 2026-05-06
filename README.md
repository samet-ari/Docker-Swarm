# Docker Swarm - Résilience et Continuité d'Activité

## Description
Déploiement d'un cluster Docker Swarm pour la continuité et la reprise d'activité (PCA/PRA) sur des machines virtuelles Debian 12.

## Architecture

| Node | Rôle | IP |
|------|------|----|
| swarm-manager | Manager Swarm | 192.168.1.10 |
| swarm-worker1 | Worker | 192.168.1.11 |
| swarm-worker2 | Worker | 192.168.1.12 |
| swarm-nfs | Stockage NFS | 192.168.1.20 |

## Services déployés

| Service | Image | Port |
|---------|-------|------|
| Registry | registry:2 | 5000 |
| MariaDB | mariadb:10.11 | - |
| PHP | php-custom:1.2 | 9000 |
| Nginx | nginx-custom:1.1 | 80 |
| VSCode Server | code-server | 8080 |
| Portainer | portainer-ce:latest | 9000 |

## Prérequis
- VMware + Debian 12
- Docker 29.3
- Docker Swarm

## Installation

### 1. Initialiser le Swarm
```bash
docker swarm init --advertise-addr 192.168.1.10
```

### 2. Ajouter les workers
```bash
docker swarm join --token <TOKEN> 192.168.1.10:2377
```

### 3. Configurer NFS
```bash
apt install -y nfs-kernel-server
mkdir -p /data/mariadb /data/registry /data/vscode
```

### 4. Déployer les services
```bash
docker service create --name registry ...
docker service create --name mariadb ...
docker service create --name php ...
docker service create --name nginx ...
docker service create --name vscode ...
```

### 5. Déployer Portainer
```bash
docker service create \
  --name portainer \
  --network swarm-network \
  --publish published=9000,target=9000 \
  --replicas 1 \
  --constraint 'node.role == manager' \
  --mount type=bind,source=/var/run/docker.sock,target=/var/run/docker.sock \
  --mount type=volume,source=portainer_data,target=/data \
  portainer/portainer-ce:latest
```

## Tests PCA/PRA

### Test 1 - Perte d'un container
```bash
docker kill $(docker ps -q -f name=php)
watch docker service ps php
```
✅ Swarm redémarre automatiquement le container

### Test 2 - Perte d'un node
```bash
# Éteindre swarm-worker1
watch docker node ls
```
✅ Les services migrent automatiquement

### Test 3 - Persistance des données (NFS)
```bash
docker kill $(docker ps -q -f name=mariadb)
# Les données restent intactes grâce au volume NFS
```
✅ Aucune perte de données

### Test 4 - Scalabilité
```bash
docker service scale php=3
docker service scale php=1
```
✅ Mise à l'échelle instantanée

## Résultats
- Haute disponibilité assurée
- Récupération automatique des services
- Données persistantes via NFS
- Scalabilité dynamique
