# TP Docker PHP — Emballer et livrer

## 1. Présentation

Ce projet consiste à conteneuriser une application PHP avec Apache
à l'aide de Docker.

Il permet de pratiquer la construction d'images, l'utilisation de
Docker Compose, le versionnement et le rollback.

## 2. Technologies utilisées

- Docker Desktop
- Docker Compose
- PHP 8.2
- Apache
- Docker Hub
- PowerShell

## 3. Structure du projet

- index.php : page principale
- info.php : informations techniques
- health.php : contrôle de santé
- Dockerfile : construction de l'image
- compose.yaml : configuration du service
- .env.example : variables d'environnement

## 4. Lancement de l'application

Copier le fichier d'environnement :

powershell
Copy-Item .env.example .env