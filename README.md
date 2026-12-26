# VeilleHub

Application PHP permettant de gérer les apprenants, les sujets et les présentations de veille.

## Prérequis

- Git
- Dwocker Desktop avec Docker Compose
- Git Bash (sous Windows)

## Installation

### 1. Cloner le projet

```bash
git clone URL_DU_DEPOT
cd veillehub
```

### 2. Configurer le projet

```bash
cp config/config.example.php config/config.php
```

Adapter les paramètres MySQL à la configuration Docker locale.

### 3. Démarrer Docker

```bash
docker compose up -d
docker compose ps
```

Attendre que MySQL soit prêt.

### 4. Importer la base de données

```bash
docker exec veillehub-db mysql -u root -proot -e "CREATE DATABASE IF NOT EXISTS veillehub"
docker exec -i veillehub-db mysql -u root -proot veillehub < database/veillehub.sql
```

### 5. Vérifier l'application

Ouvrir http://localhost:8080 et vérifier que les apprenants et les sujets s'affichent.

## Commandes utiles

Exporter la base :

```bash
docker exec veillehub-db mysqldump -u root -proot veillehub > database/veillehub.sql
```

Arrêter les conteneurs :

```bash
docker stop 
```

## Captures d'écran

Ajouter ici une capture de la page principale.

## Sécurité

Ne jamais publier de vrais mots de passe ni de données sensibles. Les identifiants root/root sont fictifs et réservés à cet exemple local.

