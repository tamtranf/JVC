#!/bin/bash

# Set the compose project name
export COMPOSE_PROJECT_NAME=jcv_kameyama_inventory

# Change to development directory and start docker compose in detached mode
cd development
docker-compose build --no-cache
docker-compose up -d
