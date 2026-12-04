# Gourmetise2026

**Projet Gourmetise – BTS SIO 2026**

## 1. Structure du projet

```text

Gourmetise2026/
│
├── Conception/
    └── Documents de conception du projet(diagrammes UML, maquettes des interfaces)
│
└── GourmetiseAPI/
    └── API du projet développée avec Symfony
```

## 2. Installation de l'API Gourmetise

### 2.1. Prérequis

- PHP 8.5.12        -    8.4.28
- Composer 2.10.3   -    2.8.8
- MySQL 8.4.3       -    8.4.13

### 2.2. Configuration de la base de données

Dans le fichier `.env`, configurer la connexion à la base de données :

```
DATABASE_URL="mysql://gourmetise:Soleil@@127.0.0.1:3306/gourmetise_db?serverVersion=8.4.3&charset=utf8mb4"
    type de connection    nom :    mdp    : Host : Port/ nom de la base  
```

Adapter les paramètres de connexion si nécessaire (identifiants, mot de passe, adresse du serveur et port)

### 2.3. Création de la base de données

Depuis le répertoire `GourmetiseAPI`, exécuter la commande :

```
php bin/console doctrine:database:create
```

### 2.4. Exécution des migrations

Pour créer les tables de la base de données, exécuter :

```
php bin/console doctrine:migrations:migrate
```

### 2.5. Lancement du serveur

Depuis le répertoire `GourmetiseAPI`, lancer le serveur de développement :

```bash
php -S 127.0.0.1:8000 -t public
```

L'API est alors accessible à l'adresse :

http://127.0.0.1:8000

### 3. Trello du projet

https://trello.com/b/bDZATMTZ/modele-kanban-gourmetise
