# My Cinema - Gestion de cinéma

Application web de gestion de cinéma permettant de gérer les films, les salles et les séances.

## 🚀 Installation

### Prérequis

- PHP 8.3+
- MySQL 8.0+

### Étapes

#### 1. Cloner le projet

```bash
git clone [url-du-projet]
cd my-cinema
```

#### 2. Créer la base de données

**Se connecter à MySQL :**

````markdown
```bash
mysql -u root -p < backend/script.sql
mysql -u root -p < backend/seed.sql
```
````

**Exécuter les scripts SQL :**

mysql -u root -p < backend/script.sql
mysql -u root -p < backend/seed.sql

#### 3. Configuration de la base de données

Les informations de connexion à la base de données sont stockées dans un fichier `.env`
(non versionné pour des raisons de sécurité).

Un fichier `.env.example` est fourni à la racine du dossier `backend/config`.

**Étapes :**

1. Copier le fichier `.env.example` et le renommer en `.env`
2. Renseigner vos identifiants MySQL dans le fichier `.env`

```env
DB_HOST=localhost
DB_NAME=My_Cinema
DB_USER=root
DB_PASSWORD=
```

## 🎬 Lancement du projet

**Vous devez démarrer 2 serveurs :**

### Terminal 1 - Backend (API)

```bash
cd backend
php -S localhost:8000
```

✅ L'API est accessible à : **http://localhost:8000**

### Terminal 2 - Frontend (Interface)

```bash
cd frontend
php -S localhost:3000
```

✅ L'application est accessible à : **http://localhost:3000**

## 📚 Utilisation

**Ouvrir votre navigateur à l'adresse :** `http://localhost:3000`

L'interface permet de gérer :

- **Films** : Créer, modifier, supprimer et lister (avec pagination)
- **Salles** : Créer, modifier, supprimer (soft delete)
- **Séances** : Créer, modifier, supprimer avec vérification des conflits horaires

## 🔧 Technologies utilisées

- **Backend** : PHP 8.3 (POO, MVC, PDO) sur port **8000**
- **Base de données** : MySQL
- **Frontend** : HTML, CSS, JavaScript sur port **3000**
- **API** : REST (JSON)

## 📁 Structure du projet

```
my-cinema/
├── backend/                   # API PHP (port 8000)
│   ├── index.php              # Point d'entrée API
│   ├── config/
│   │ ├── .env.example       # Exemple de configuration (versionné)
│   │ ├── env.php            # Chargement des variables d’environnement
│   │ └── database.php       # Connexion PDO
│   ├── controllers/           # Contrôleurs
│   ├── models/                # Entités
│   ├── repositories/          # Accès données
│   ├── services/              # Logique métier
│   ├── script.sql             # Création BDD
│   └── seed.sql               # Données de test
└── frontend/                  # Interface web (port 3000)
    ├── index.html             # Page principale
    ├── style.css              # Styles
    └── app.js                 # Logique + appels API
```

## 🔌 API Endpoints

**URL de base :** `http://localhost:8000/index.php`

### Films

- `GET ?action=list_movies&page=1&limit=20` - Liste paginée
- `POST ?action=create_movie` - Créer
- `PUT ?action=update_movie&id={id}` - Modifier
- `DELETE ?action=delete_movie&id={id}` - Supprimer

### Salles

- `GET ?action=list_rooms` - Liste
- `POST ?action=create_room` - Créer
- `PUT ?action=update_room&id={id}` - Modifier
- `DELETE ?action=delete_room&id={id}` - Supprimer (soft delete)

### Séances

- `GET ?action=list_screenings` - Liste
- `POST ?action=create_screening` - Créer
- `PUT ?action=update_screening&id={id}` - Modifier
- `DELETE ?action=delete_screening&id={id}` - Supprimer

## ⚠️ Remarques importantes

### Ports utilisés

- **Backend (API)** : `http://localhost:8000`
- **Frontend (Interface)** : `http://localhost:3000`

### Contraintes métier

- ❌ Impossible de supprimer un film ayant des séances associées
- ❌ Impossible de créer deux séances au même horaire dans la même salle
- ❌ Impossible de créer des séances qui se chevauchent (durée du film prise en compte)

### Règles de gestion

- **Soft delete** : Les salles supprimées restent en base avec `deleted_at` renseigné
- **Pagination** : Liste des films limitée à 10 par page
- **Validation** : Toutes les validations métier sont effectuées côté backend
