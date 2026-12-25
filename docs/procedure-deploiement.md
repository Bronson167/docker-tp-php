# Procédure de déploiement

## 1. Introduction

Ce document explique comment lancer mon application PHP avec Docker.

## 2. Préparer le projet

Ouvrir PowerShell et entrer dans le dossier du projet :

cd C:\docker-tp-php


## 3. Construire l'image Docker

Exécuter la commande :

docker build -t mon-app-php:1.1.0 .


## 4. Lancer l'application

Choisir la version :

$env:APP_VERSION="1.1.0"


Démarrer l'application :

docker compose up -d


## 5. Vérifier l'application

Vérifier si le conteneur fonctionne :

docker compose ps


Ouvrir les liens suivants dans le navigateur :

- http://localhost:8080
- http://localhost:8080/info.php
- http://localhost:8080/health.php

## 6. Revenir à une ancienne version

Pour revenir à la version 1.0.0, exécuter :

$env:APP_VERSION="1.0.0"
docker compose up -d


Vérifier le résultat :


docker compose ps


## 7. Arrêter l'application

Pour arrêter l'application :


docker compose down


## 8. Images Docker

Les deux versions de mon application sont publiées sur Docker Hub :

- bronson167/mon-app-php:1.0.0
- bronson167/mon-app-php:1.1.0