# 🚀 Guide de Déploiement SENID

## Vue d'ensemble

Ce guide explique comment déployer SENID sur l'infrastructure propre de chaque consulat. Chaque consulat maintient sa propre installation sur ses serveurs avec son domaine personnalisé.

## 🏗️ Architecture de Déploiement Réelle

```
┌─────────────────────────────────────────────────────────────┐
│                 Consulats Indépendants                     │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─────────────────────────────────────────────────────────┐ │
│  │           Consulat de Paris                             │ │
│  │                                                         │ │
│  │  🌐 consulat-senegal-paris.fr                          │ │
│  │  🖥️  Serveur: 192.168.1.100                           │ │
│  │  🗄️  MySQL: senid_paris                               │ │
│  │  📧 Email: contact@consulat-senegal-paris.fr           │ │
│  └─────────────────────────────────────────────────────────┘ │
│                                                             │
│  ┌─────────────────────────────────────────────────────────┐ │
│  │           Consulat de New York                          │ │
│  │                                                         │ │
│  │  🌐 consulate-senegal-newyork.org                      │ │
│  │  🖥️  Serveur: 10.0.1.50                               │ │
│  │  🗄️  MySQL: senid_newyork                             │ │
│  │  📧 Email: contact@consulate-senegal-newyork.org       │ │
│  └─────────────────────────────────────────────────────────┘ │
│                                                             │
│  ┌─────────────────────────────────────────────────────────┐ │
│  │           Consulat de Madrid                            │ │
│  │                                                         │ │
│  │  🌐 consulado-senegal-madrid.es                        │ │
│  │  🖥️  Serveur: 172.16.0.25                             │ │
│  │  🗄️  MySQL: senid_madrid                              │ │
│  │  📧 Email: contacto@consulado-senegal-madrid.es        │ │
│  └─────────────────────────────────────────────────────────┘ │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

## 📋 Prérequis par Consulat

### Infrastructure Minimale
- **Serveur dédié** ou VPS avec accès root
- **Domaine propre** du consulat
- **Certificat SSL** (Let's Encrypt ou commercial)
- **Accès Internet** pour les mises à jour
- **Sauvegarde** locale ou cloud

### Spécifications Techniques
- **OS**: Ubuntu 20.04+ / CentOS 8+ / Debian 11+
- **RAM**: 4GB minimum, 8GB recommandé
- **Stockage**: 50GB minimum, 100GB recommandé
- **CPU**: 2 cores minimum, 4 cores recommandé
- **Bande passante**: 100 Mbps minimum

## 🌍 Exemples de Déploiement par Consulat

### Consulat de Paris
```bash
# Domaine: consulat-senegal-paris.fr
# Serveur: Ubuntu 22.04 LTS
# Base de données: MySQL 8.0

./install-consulat.sh paris consulat-senegal-paris.fr
```

### Consulat de New York
```bash
# Domaine: consulate-senegal-newyork.org
# Serveur: CentOS 8
# Base de données: MariaDB 10.6

./install-consulat.sh newyork consulate-senegal-newyork.org
```

### Consulat de Madrid
```bash
# Domaine: consulado-senegal-madrid.es
# Serveur: Debian 11
# Base de données: MySQL 8.0

./install-consulat.sh madrid consulado-senegal-madrid.es
```

## 🔧 Configuration Spécifique par Consulat

### Variables d'Environnement Importantes

#### Consulat de Paris
```env
APP_NAME="SENID - Consulat de Paris"
APP_URL=https://consulat-senegal-paris.fr

CONSULAT_NAME="Consulat Général du Sénégal à Paris"
CONSULAT_CITY="Paris"
CONSULAT_COUNTRY="France"
CONSULAT_CODE="PAR"
CONSULAT_TIMEZONE="Europe/Paris"
CONSULAT_LANGUAGE="fr"
CONSULAT_CURRENCY="EUR"

MAIL_FROM_ADDRESS=noreply@consulat-senegal-paris.fr
MAIL_FROM_NAME="Consulat du Sénégal à Paris"
```

#### Consulat de New York
```env
APP_NAME="SENID - Consulate of New York"
APP_URL=https://consulate-senegal-newyork.org

CONSULAT_NAME="Consulate General of Senegal in New York"
CONSULAT_CITY="New York"
CONSULAT_COUNTRY="United States"
CONSULAT_CODE="NYC"
CONSULAT_TIMEZONE="America/New_York"
CONSULAT_LANGUAGE="en"
CONSULAT_CURRENCY="USD"

MAIL_FROM_ADDRESS=noreply@consulate-senegal-newyork.org
MAIL_FROM_NAME="Consulate of Senegal in New York"
```

## 🚀 Processus de Déploiement

### 1. Préparation du Serveur
```bash
# Mise à jour du système
sudo apt update && sudo apt upgrade -y

# Installation des prérequis
sudo apt install -y nginx mysql-server php8.2-fpm php8.2-cli \
    php8.2-mysql php8.2-zip php8.2-gd php8.2-mbstring \
    php8.2-curl php8.2-xml php8.2-bcmath composer \
    nodejs npm git certbot python3-certbot-nginx

# Configuration de MySQL
sudo mysql_secure_installation
```

### 2. Téléchargement et Installation
```bash
# Télécharger SENID
wget https://github.com/senegal-consulat/senid/archive/main.zip
unzip main.zip
cd senid-main

# Rendre le script exécutable
chmod +x scripts/install-consulat.sh

# Lancer l'installation
sudo ./scripts/install-consulat.sh [code-consulat] [domaine-consulat]
```

### 3. Configuration Post-Installation
```bash
# Accéder au répertoire d'installation
cd /var/www/senid-[code-consulat]

# Configurer les paramètres spécifiques
nano .env

# Créer le premier utilisateur administrateur
php artisan make:admin-user
```

## 🔒 Sécurisation

### Configuration du Firewall
```bash
# UFW (Ubuntu/Debian)
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # HTTP
sudo ufw allow 443/tcp   # HTTPS
sudo ufw enable

# Fail2ban pour la protection SSH
sudo apt install fail2ban
sudo systemctl enable fail2ban
```

### Configuration SSL
```bash
# Let's Encrypt (gratuit)
sudo certbot --nginx -d [domaine-consulat]

# Renouvellement automatique
echo "0 12 * * * /usr/bin/certbot renew --quiet" | sudo crontab -
```

### Durcissement de la Sécurité
```bash
# Désactiver l'accès root SSH
sudo sed -i 's/PermitRootLogin yes/PermitRootLogin no/' /etc/ssh/sshd_config

# Changer le port SSH par défaut
sudo sed -i 's/#Port 22/Port 2222/' /etc/ssh/sshd_config

# Redémarrer SSH
sudo systemctl restart ssh
```

## 📊 Monitoring et Maintenance

### Surveillance Système
```bash
# Installation de monitoring basique
sudo apt install htop iotop nethogs

# Logs système
sudo journalctl -u nginx -f
sudo journalctl -u php8.2-fpm -f
tail -f /var/www/senid-[code]/storage/logs/laravel.log
```

### Sauvegardes Automatiques
```bash
# Script de sauvegarde quotidienne
cat > /etc/cron.daily/senid-backup << 'EOF'
#!/bin/bash
cd /var/www/senid-[code-consulat]
./scripts/backup.sh --auto
EOF

chmod +x /etc/cron.daily/senid-backup
```

### Mises à jour
```bash
# Mise à jour manuelle
cd /var/www/senid-[code-consulat]
./scripts/update.sh --backup

# Mise à jour automatique (optionnel)
echo "0 3 * * 0 cd /var/www/senid-[code-consulat] && ./scripts/update.sh --backup" | crontab -
```

## 🌐 Configuration DNS

### Enregistrements DNS Requis
```dns
# Enregistrement A principal
consulat-senegal-paris.fr.     IN  A     192.168.1.100

# Enregistrement CNAME pour www
www.consulat-senegal-paris.fr. IN  CNAME consulat-senegal-paris.fr.

# Enregistrement MX pour les emails
consulat-senegal-paris.fr.     IN  MX 10 mail.consulat-senegal-paris.fr.

# Enregistrements de sécurité
consulat-senegal-paris.fr.     IN  TXT   "v=spf1 include:_spf.google.com ~all"
_dmarc.consulat-senegal-paris.fr. IN TXT "v=DMARC1; p=quarantine; rua=mailto:dmarc@consulat-senegal-paris.fr"
```

## 📞 Support et Maintenance

### Contacts Techniques
- **Support SENID**: support@senid.sn
- **Documentation**: https://docs.senid.sn
- **Mises à jour**: https://github.com/senegal-consulat/senid

### Maintenance Préventive
- ✅ **Quotidienne**: Vérification des logs
- ✅ **Hebdomadaire**: Mise à jour de sécurité
- ✅ **Mensuelle**: Sauvegarde complète
- ✅ **Trimestrielle**: Audit de sécurité

### Procédures d'Urgence
```bash
# Mode maintenance d'urgence
php artisan down --message="Maintenance d'urgence"

# Restauration depuis sauvegarde
./scripts/restore.sh /var/backups/senid/backup_YYYYMMDD_HHMMSS

# Redémarrage complet des services
sudo systemctl restart nginx php8.2-fpm mysql
```

## 📈 Optimisation des Performances

### Configuration Nginx
```nginx
# /etc/nginx/sites-available/senid-[code-consulat]
server {
    listen 443 ssl http2;
    server_name [domaine-consulat];
    root /var/www/senid-[code-consulat]/public;
    
    # Optimisations
    gzip on;
    gzip_types text/css application/javascript application/json;
    
    # Cache des assets statiques
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
    
    # Sécurité
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";
}
```

### Configuration PHP
```ini
# /etc/php/8.2/fpm/pool.d/senid.conf
[senid]
user = www-data
group = www-data
listen = /run/php/php8.2-fpm-senid.sock
pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35
```

## 🎯 Checklist de Déploiement

### Avant le Déploiement
- [ ] Serveur configuré et sécurisé
- [ ] Domaine configuré et DNS propagé
- [ ] Certificat SSL installé
- [ ] Base de données créée
- [ ] Sauvegardes configurées

### Pendant le Déploiement
- [ ] Installation SENID réussie
- [ ] Configuration consulat appliquée
- [ ] Tests de fonctionnement OK
- [ ] Utilisateur admin créé
- [ ] Données de test importées

### Après le Déploiement
- [ ] Formation des utilisateurs
- [ ] Documentation remise
- [ ] Monitoring activé
- [ ] Support technique configuré
- [ ] Plan de maintenance établi

---

**Chaque consulat est autonome et responsable de sa propre installation SENID** 🏛️ 
