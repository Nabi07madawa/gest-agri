# GestAgri - Système de Gestion Agricole

Plateforme de gestion agricole pour la Côte d'Ivoire : producteurs, parcelles, intrants, productions, finances, coopératives et partenaires.

## Prérequis

- PHP 8.3+
- MySQL 8.x
- Composer 2.x

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configurer le fichier `.env` :
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gest_agri
DB_USERNAME=root
DB_PASSWORD=
```

### Option 1 : Importer la base de données directement (recommandé)
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS gest_agri"
mysql -u root gest_agri < database/gest_agri.sql
php artisan storage:link
php artisan filament:assets
php artisan serve
```

### Option 2 : Recréer la base depuis les migrations
```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan filament:assets
php artisan serve
```

## Comptes d'accès

| Interface | URL | Email | Mot de passe | Rôle |
|-----------|-----|-------|-------------|------|
| Admin | http://127.0.0.1:8000/admin | admin@gestagri.ci | password | Administrateur |
| Admin (lecteur) | http://127.0.0.1:8000/admin | mamadou.kone@email.ci | password | Lecteur (consultation) |
| Portail Producteur | http://127.0.0.1:8000/portail/login | aminata.bamba@email.ci | password | Producteur |
| Portail Producteur | http://127.0.0.1:8000/portail/login | mamadou.kone@email.ci | password | Producteur |
| Page d'accueil | http://127.0.0.1:8000 | — | — | Public |

## Fonctionnalités

### Panel Administrateur (Filament)
- **Dashboard** avec statistiques, graphiques et notifications (stock bas, campagne à venir)
- **Gestion Producteurs** : CRUD complet, export CSV, export PDF individuel et liste
- **Gestion Parcelles** : code, superficie, culture, localisation
- **Gestion Intrants** : stock, prix, fournisseur
- **Gestion Productions** : récoltes par campagne
- **Gestion Finances** : revenus et dépenses par campagne
- **Gestion Coopératives** : membres et responsables
- **Gestion Partenaires** : CNRA, FIRCA, ANADER, AIS Plants, fournisseurs
- **Gestion Distributions** : intrants distribués aux producteurs
- **Gestion Utilisateurs** : rôles admin/lecteur
- **Rapports PDF** : fiches producteurs, rapport production, rapport financier

### Rôles et Permissions
- **Administrateur** : accès complet (création, modification, suppression)
- **Lecteur** : consultation uniquement (pas de modification)

### Portail Producteur
- Dashboard personnel avec statistiques
- Visualisation des parcelles et productions
- Historique des distributions d'intrants reçues
- Profil personnel

### Notifications
- Alerte stock bas (< 10 unités)
- Alerte rupture de stock (0 unités)
- Notification campagne à venir

### Exports PDF
- Fiche individuelle producteur
- Liste complète des producteurs
- Rapport de production par campagne
- Rapport financier par campagne

## Déploiement Railway

Variables d'environnement à configurer :
```
APP_NAME=GestAgri
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-app.railway.app
APP_KEY=base64:aA4SAZHpMr9zizwihk7GgBuWiDgC12VGV7JWC9OJ8HU=
APP_LOCALE=fr
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

## Technologies

- **Backend** : Laravel 13 / PHP 8.4
- **Panel Admin** : Filament v5
- **Base de données** : MySQL 8
- **PDF** : DomPDF (barryvdh/laravel-dompdf)
- **Permissions** : Spatie Laravel Permission
- **Thème** : Couleurs Côte d'Ivoire (Orange #FF8200, Vert #009A44)
