#!/bin/bash
docker service create \
  --name portainer \
  --network swarm-network \
  --publish published=9000,target=9000 \
  --replicas 1 \
  --constraint 'node.role == manager' \
  --mount type=bind,source=/var/run/docker.sock,target=/var/run/docker.sock \
  --mount type=volume,source=portainer_data,target=/data \
  portainer/portainer-ce:latest
