# 🏛️ Guide d'Installation SENID

## Vue d'ensemble

SENID (Système de gestion des cartes d'identité consulaires sénégalaises) est conçu pour être installé individuellement dans chaque consulat. Chaque installation est autonome avec sa propre base de données et configuration.

## 🏗️ Architecture de Déploiement

```
┌─────────────────────────────────────────────────────────────┐
│                    SENID Multi-Consulat                     │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐ │
│  │   Consulat      │  │   Consulat      │  │   Consulat      │ │
│  │     Paris       │  │   New York      │  │    Madrid       │ │
│  │                 │  │                 │  │                 │ │
│  │ paris.senid.sn  │  │newyork.senid.sn │  │madrid.senid.sn  │ │
│  │                 │  │                 │  │                 │ │
│  │ ┌─────────────┐ │  │ ┌─────────────┐ │  │ ┌─────────────┐ │ │
│  │ │   MySQL     │ │  │ │   MySQL     │ │  │ │   MySQL     │ │ │
│  │ │ senid_paris │ │  │ │senid_newyork│ │  │ │senid_madrid │ │ │
│  │ └─────────────┘ │  │ └─────────────┘ │  │ └─────────────┘ │ │
│  └─────────────────┘  └─────────────────┘  └─────────────────┘ │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

## 📋 Prérequis

### Serveur
- **OS**: Ubuntu 20.04+ / CentOS 8+ / Debian 11+
- **RAM**: 2GB minimum, 4GB recommandé
- **Stockage**: 20GB minimum, 50GB recommandé
- **CPU**: 2 cores minimum

### Logiciels
- **PHP**: 8.2+
- **MySQL**: 8.0+ ou MariaDB 10.6+
- **Nginx**: 1.18+ ou Apache 2.4+
- **Node.js**: 18+
- **Composer**: 2.0+
- **Git**: 2.0+

### Extensions PHP requises
```bash
php-cli php-fpm php-mysql php-zip php-gd php-mbstring 
php-curl php-xml php-bcmath php-json php-tokenizer
```

## 🚀 Installation Automatique

### 1. Télécharger le script d'installation
```bash
wget https://raw.githubusercontent.com/senegal-consulat/senid/main/scripts/install-consulat.sh
chmod +x install-consulat.sh
```

### 2. Exécuter l'installation
```bash
# Pour le consulat de Paris
./install-consulat.sh paris paris.senid.sn

# Pour le consulat de New York
./install-consulat.sh newyork newyork.senid.sn

# Pour le consulat de Madrid
./install-consulat.sh madrid madrid.senid.sn
```

Le script va automatiquement :
- ✅ Vérifier les prérequis
- ✅ Créer la base de données
- ✅ Installer les dépendances
- ✅ Configurer l'environnement
- ✅ Migrer la base de données
- ✅ Configurer le serveur web
- ✅ Installer le certificat SSL
- ✅ Optimiser l'application

## 🔧 Installation Manuelle

### 1. Cloner le repository
```bash
git clone https://github.com/senegal-consulat/senid.git /var/www/senid-paris
cd /var/www/senid-paris
```

### 2. Installer les dépendances
```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### 3. Configurer l'environnement
```bash
# Copier le fichier d'exemple pour le consulat
cp env-examples/consulat-paris.env .env

# Générer la clé d'application
php artisan key:generate

# Éditer le fichier .env avec vos paramètres
nano .env
```

### 4. Configurer la base de données
```sql
CREATE DATABASE senid_paris CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'senid_paris'@'localhost' IDENTIFIED BY 'mot_de_passe_securise';
GRANT ALL PRIVILEGES ON senid_paris.* TO 'senid_paris'@'localhost';
FLUSH PRIVILEGES;
```

### 5. Migrer la base de données
```bash
php artisan migrate --force
php artisan db:seed --class=DemoDataSeeder
```

### 6. Configurer les permissions
```bash
sudo chown -R www-data:www-data /var/www/senid-paris
sudo chmod -R 755 /var/www/senid-paris
sudo chmod -R 775 /var/www/senid-paris/storage
sudo chmod -R 775 /var/www/senid-paris/bootstrap/cache
```

## 🌐 Configuration du Serveur Web

### Nginx
```nginx
server {
    listen 80;
    server_name paris.senid.sn;
    root /var/www/senid-paris/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

### Apache
```apache
<VirtualHost *:80>
    ServerName paris.senid.sn
    DocumentRoot /var/www/senid-paris/public
    
    <Directory /var/www/senid-paris/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## 🔒 Configuration SSL

### Let's Encrypt (Recommandé)
```bash
sudo certbot --nginx -d paris.senid.sn
```

### Certificat personnalisé
```bash
# Copier vos certificats
sudo cp your-cert.crt /etc/ssl/certs/
sudo cp your-key.key /etc/ssl/private/

# Configurer Nginx
ssl_certificate /etc/ssl/certs/your-cert.crt;
ssl_certificate_key /etc/ssl/private/your-key.key;
```

## ⚙️ Configuration Spécifique du Consulat

### Variables d'environnement importantes
```bash
# Informations du consulat
CONSULAT_NAME="Consulat Général du Sénégal à Paris"
CONSULAT_CITY="Paris"
CONSULAT_COUNTRY="France"
CONSULAT_CODE="PAR"
CONSULAT_TIMEZONE="Europe/Paris"
CONSULAT_LANGUAGE="fr"
CONSULAT_CURRENCY="EUR"

# Limites
CONSULAT_MAX_CITIZENS=15000
CONSULAT_MAX_CARDS_DAY=100
CONSULAT_MAX_USERS=25

# Services activés
CONSULAT_SERVICE_CARTE=true
CONSULAT_SERVICE_PASSEPORT=true
CONSULAT_SERVICE_VISA=false
```

## 📊 Monitoring et Maintenance

### Logs
```bash
# Logs Laravel
tail -f /var/www/senid-paris/storage/logs/laravel.log

# Logs Nginx
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log

# Logs système
journalctl -u nginx -f
journalctl -u php8.2-fpm -f
```

### Commandes de maintenance
```bash
# Nettoyer les caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Optimiser l'application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Mettre à jour
git pull
composer install --no-dev
php artisan migrate --force
npm run build
```

### Tâches planifiées
```bash
# Ajouter au crontab
* * * * * cd /var/www/senid-paris && php artisan schedule:run >> /dev/null 2>&1

# Sauvegarde quotidienne
0 2 * * * cd /var/www/senid-paris && php artisan backup:run
```

## 🔄 Mise à jour

### Mise à jour automatique
```bash
cd /var/www/senid-paris
./scripts/update.sh
```

### Mise à jour manuelle
```bash
# Sauvegarder
php artisan backup:run

# Mettre à jour le code
git pull

# Mettre à jour les dépendances
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Migrer la base de données
php artisan migrate --force

# Optimiser
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🛡️ Sécurité

### Recommandations
- ✅ Utiliser HTTPS uniquement
- ✅ Configurer un firewall (UFW/iptables)
- ✅ Mettre à jour régulièrement le système
- ✅ Utiliser des mots de passe forts
- ✅ Activer l'authentification 2FA
- ✅ Sauvegarder régulièrement
- ✅ Monitorer les logs

### Configuration du firewall
```bash
# UFW
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable

# Fail2ban
sudo apt install fail2ban
sudo systemctl enable fail2ban
```

## 📦 Sauvegarde

### Configuration automatique
```bash
# Installer le package de sauvegarde
composer require spatie/laravel-backup

# Configurer dans config/backup.php
php artisan vendor:publish --provider="Spatie\Backup\BackupServiceProvider"

# Tester la sauvegarde
php artisan backup:run
```

### Sauvegarde manuelle
```bash
# Base de données
mysqldump -u senid_paris -p senid_paris > backup_$(date +%Y%m%d_%H%M%S).sql

# Fichiers
tar -czf senid_backup_$(date +%Y%m%d_%H%M%S).tar.gz /var/www/senid-paris
```

## 🆘 Dépannage

### Problèmes courants

#### Erreur 500
```bash
# Vérifier les logs
tail -f storage/logs/laravel.log

# Vérifier les permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

#### Base de données inaccessible
```bash
# Vérifier la connexion
php artisan tinker
DB::connection()->getPdo();
```

#### Assets non chargés
```bash
# Recompiler les assets
npm run build

# Vérifier les liens symboliques
php artisan storage:link
```

## 📞 Support

- **Documentation**: https://docs.senid.sn
- **Support technique**: support@senid.sn
- **Issues GitHub**: https://github.com/senegal-consulat/senid/issues
- **Communauté**: https://community.senid.sn

## 📄 Licence

SENID est distribué sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

---

**Développé avec ❤️ pour les consulats du Sénégal** 
