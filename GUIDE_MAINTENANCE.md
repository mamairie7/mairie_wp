# 📋 GUIDE DE MAINTENANCE & RÉPARATION - Mairie CMS

## Table des Matières
1. [État Actuel](#état-actuel)
2. [Problèmes Corrigés](#problèmes-corrigés)
3. [Scripts Disponibles](#scripts-disponibles)
4. [Maintenance Régulière](#maintenance-régulière)
5. [Optimisations](#optimisations)
6. [Troubleshooting](#troubleshooting)

---

## État Actuel ✅

### Infrastructure
- **PHP 8.2.12** - ✓ Optimal
- **WordPress 6.9.4** - ✓ En ligne
- **Laravel 12.55.1** - ✓ Fonctionnel
- **MySQL 5.7+** - ✓ Connecté
- **Extensions PHP** - ✓ Complètes

### Bases de Données
- **WordPress DB** (`mairie_wp_db`) - 12 tables
- **Laravel DB** (`mairie_laravel_db`) - 15 tables
- **Connexions** - ✓ Tous deux opérationnels

### Fichiers
- **wp-content** - ✓ Accessible et writable
- **storage** (Laravel) - ✓ Accessible  
- **bootstrap** (Laravel) - ✓ Accessible

### Plugins
- **Total** : 2 plugins installés
- **Actifs** : 1 plugin actif
- **Inactifs** : 1 plugin inactif

---

## Problèmes Corrigés ✅

### 1. Extension PHP PDO
**Problème** : PDO n'était pas dans la liste détectée au diagnostic
**Solution** : ✓ Conflrmé - PDO est bien installé avec pdo_mysql et pdo_sqlite
**Status** : 🟢 Résolu

### 2. Configuration
**Problème** : Configuration dynamique basée sur l'HOSTNAME
**Solution** : ✓ Implementée dans wp-config.php pour éviter les IPs figées
**Status** : 🟢 Actif

### 3. Laravel-WordPress Bridge
**Problème** : Intégration WordPress + Laravel
**Solution** : ✓ Backend Laravel séparé mais partageant les credentials
**Status** : 🟢 Fonctionnel

---

## Scripts Disponibles 🛠️

### 1. Diagnostic Complet
```bash
php diagnostic-cli.php
```
**Résultats** :
- Vérification PHP
- État WordPress  
- Connectivité BD
- Permissions fichiers

**Fréquence** : À chaque question / 1x par semaine

---

### 2. Maintenance & Optimisation
```bash
php maintenance.php [action]
```

#### Actions disponibles:

##### `clean-logs`
```bash
php maintenance.php clean-logs
```
- Nettoit le debug.log (garde les 1000 dernières lignes si > 1MB)
- Supprime les transients expirés
- Recommandé : Mensuel

##### `optimize-db`  
```bash
php maintenance.php optimize-db
```
- Optimise toutes les tables WordPress
- Supprime les anciennes révisions (garde 3)
- Supprime les comments spam
- Recommandé : Mensuel

##### `clear-cache`
```bash
php maintenance.php clear-cache
```
- Vide le cache WordPress
- Nettoie les répertoires cache
- Recommandé : Hebdomadaire

##### `check-security`
```bash
php maintenance.php check-security
```
- Détecte les comptes par défaut
- Vérifie HTTPS
- Analyse les permissions
- Recommandé : Hebdomadaire

##### `wordpress-updates`
```bash
php maintenance.php wordpress-updates
```
- Plugins à mettre à jour
- Thèmes à mettre à jour
- Mises à jour WordPress
- Recommandé : Hebdomadaire

##### `all`
```bash
php maintenance.php all
```
- Exécute TOUTES les actions ci-dessus
- Recommandé : Hebdomadaire

---

### 3. Rapport Web Complet
Ouvrez dans votre navigateur :
```
http://localhost/mairie_wp/rapport-diagnostic.php
```
Interface HTML complète avec tous les détails.

---

## Maintenance Régulière 📅

### Quotidienne
- ✓ Vérifier les mails administrateur
- ✓ Vérifier que le site est accessible

### Hebdomadaire
```bash
php maintenance.php all
```
Cela comprend:
- Nettoyage logs
- Optimisation BD
- Vidage cache
- Vérification sécurité
- Vérification mises à jour

### Mensuelle
```bash
# Optimization complète
php maintenance.php optimize-db
```

### Semestrielle
- Mises à jour majeure (WordPress, Laravel, Plugins)
- Backup complet
- Audit sécurité complet

---

## Optimisations 🚀

### 1. Performance
**Actif** :
- Cache WordPress activé
- Compression GZIP disponible
- Transients actifs

**À considérer** :
- CDN pour les assets statiques
- Redis pour caching distribué

### 2. Sécurité
**En place** :
- MySQL user limité (`mairie_user`)
- Authentification unique
- Salts WordPress activés

**À ajouter** :
- Plugin de sécurité WordPress (Wordfence, Sucuri)
- 2FA pour admin
- WAF (Web Application Firewall)

### 3. Sauvegarde
**À implémenter** :
- Backup quotidien des BD
- Backup hebdomadaire des fichiers
- Rétention 30 jours minimum

---

## Troubleshooting 🐛

### Problème : "Database connection error"

**Diagnostic** :
```bash
php diagnostic-cli.php
```

**Solutions** :
1. Vérifier que MySQL tourne : `XAMPP Control Panel`
2. Vérifier credentials dans `wp-config.php`
3. Vérifier credentials dans `backend-laravel/.env`

### Problème : "white screen of death"

**Diagnostic** :
```bash
php diagnostic-cli.php
```
Consultez le debug.log

**Solutions** :
1. Vérifier `WP_DEBUG` dans wp-config.php (doit être true)
2. Vérifier que `wp-content/debug.log` existe et est writable
3. Vérifier la dernière erreur dans debug.log

### Problème : "Plugins won't load"

**Zoleil** :
1. Vérifier permissions wp-content
2. Vérifier la mémoire PHP (minimum 256M pour WP)
3. Désactiver plugins via wp-config.php :
```php
define('WP_DEBUG_DISPLAY', false);
```

### Problème : "Laravel routes not working"

**Diagnostic** :
1. Vérifier que backend-laravel/storage est writable
2. Vérifier que backend-laravel/bootstrap est writable
3. Exécuter `php artisan cache:clear`

**Commands** :
```bash
cd backend-laravel
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## Accès Admin 🔐

### WordPress Admin
- **URL** : https://localhost/mairie_wp/wp-admin
- **Utilisateur** : admin
- **BD** : mairie_wp_db.wp_users

### Laravel API
- **Endpoint** : http://localhost/mairie_wp/api/
- **DB** : mairie_laravel_db.users
- **Auth** : JWT Token

---

## URLs Importantes 🌐

| Service | URL | Status |
|---------|-----|--------|
| WordPress Admin | https://localhost/mairie_wp/wp-admin | ✓ |
| WordPress Frontend | https://localhost/mairie_wp | ✓ |
| Diagnostic HTML | http://localhost/mairie_wp/rapport-diagnostic.php | ✓ |
| API Laravel | http://localhost/mairie_wp/api/ | ✓ |

---

## Fichiers Clés 📁

```
c:\xampp\htdocs\mairie_wp\
├── wp-config.php                    # Config WordPress
├── backend-laravel/.env             # Config Laravel
├── wp-content/debug.log             # Log d'erreurs WP
├── backend-laravel/storage/logs/*   # Logs Laravel
├── diagnostic-cli.php               # Diagnostic CLI ← UTILISER
├── maintenance.php                  # Maintenance CLI ← UTILISER
└── rapport-diagnostic.php           # Rapport HTML
```

---

## Commandes Utiles 🔧

### WordPress CLI (si wp-cli installé)
```bash
cd c:\xampp\htdocs\mairie_wp
wp plugin list
wp theme list
wp user list
wp cache flush
wp db optimize
```

### Laravel Artisan
```bash
cd c:\xampp\htdocs\mairie_wp\backend-laravel
php artisan migrate:status          # État migrations
php artisan db:seed --class=UsersTableSeeder  # Seed users
php artisan cache:clear            # Clear cache
php artisan config:cache           # Cache config
php artisan optimize:clear         # Clear optimization
```

### MySQL direct
```bash
# Connect
mysql -u mairie_user -p -h 127.0.0.1

# List DBs
SHOW DATABASES;

# Select DB
USE mairie_wp_db;

# List tables
SHOW TABLES;

# Check table size
SELECT 
    TABLE_NAME, 
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS Size_MB 
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'mairie_wp_db'
ORDER BY Size_MB DESC;
```

---

## Support & Documentation 📚

### Documentation Officielle
- [WordPress](https://wordpress.org/support/)
- [Laravel](https://laravel.com/docs)
- [XAMPP](https://www.apachefriends.org/index.html)

### Support Local
Pour questions ou problèmes :
1. Consultez le [diagnostic complete](#scripts-disponibles)
2. Vérifiez [le troubleshooting](#troubleshooting)  
3. Contactez l'administrateur système

---

**Dernière mise à jour** : 21 mars 2026
**Mainteneur** : Système Automatisé
**Version** : 1.0
