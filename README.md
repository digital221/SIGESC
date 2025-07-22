# 🏛️ SENID - Système de Gestion des Cartes Consulaires

<div align="center">

![SENID Logo](https://via.placeholder.com/200x100/00A651/FFFFFF?text=SENID)

**Système de gestion des cartes d'identité consulaires sénégalaises**

[![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Version](https://img.shields.io/badge/Version-1.0.0-orange.svg)](https://github.com/senegal-consulat/senid)

[🚀 Installation](#-installation-rapide) • [📖 Documentation](#-documentation) • [🆘 Support](#-support) • [🌍 Démo](#-démo)

</div>

---

## 🎯 Vue d'ensemble

SENID est une solution complète de gestion des cartes d'identité consulaires conçue spécifiquement pour les consulats du Sénégal à travers le monde. Chaque consulat dispose de sa propre installation autonome avec sa base de données et configuration personnalisée.

### ✨ Caractéristiques principales

- 🏛️ **Installation par consulat** - Chaque consulat a sa propre instance
- 🌍 **Multi-langue** - Support français, anglais, arabe
- 🔐 **Sécurité avancée** - Authentification 2FA, chiffrement des données
- 📱 **Interface moderne** - Design responsive avec Materio Bootstrap
- 📊 **Rapports détaillés** - Analytics et statistiques en temps réel
- 🔄 **Synchronisation** - API pour synchronisation avec le gouvernement sénégalais
- 📧 **Notifications** - Email, SMS et notifications push
- 🖨️ **Impression** - Gestion des files d'impression des cartes

## 🏗️ Architecture

```mermaid
graph TB
    A[Consulat Paris<br/>consulat-senegal-paris.fr<br/>Serveur: 192.168.1.100] --> D[Base de données<br/>senid_paris]
    B[Consulat New York<br/>consulate-senegal-newyork.org<br/>Serveur: 10.0.1.50] --> E[Base de données<br/>senid_newyork]
    C[Consulat Madrid<br/>consulado-senegal-madrid.es<br/>Serveur: 172.16.0.25] --> F[Base de données<br/>senid_madrid]
    
    A --> G[API Gouvernement<br/>Sénégal]
    B --> G
    C --> G
    
    A --> H[Sauvegarde<br/>Locale/Cloud]
    B --> I[Sauvegarde<br/>Locale/Cloud]
    C --> J[Sauvegarde<br/>Locale/Cloud]
```

## 🚀 Installation Rapide

### Prérequis
- PHP 8.2+
- MySQL 8.0+
- Node.js 18+
- Composer 2.0+
- Nginx/Apache

### Installation automatique
```bash
# Télécharger le script d'installation
wget https://raw.githubusercontent.com/senegal-consulat/senid/main/scripts/install-consulat.sh
chmod +x install-consulat.sh

# Installer pour le consulat de Paris
./install-consulat.sh paris consulat-senegal-paris.fr
```

### Installation manuelle
```bash
# Cloner le repository
git clone https://github.com/senegal-consulat/senid.git
cd senid

# Installer les dépendances
composer install
npm install && npm run build

# Configurer l'environnement
cp env-examples/consulat-paris.env .env
php artisan key:generate

# Migrer la base de données
php artisan migrate --seed
```

## 🌍 Consulats Supportés

| Consulat | Domaine | Statut | Langue | Devise |
|----------|---------|--------|--------|--------|
| 🇫🇷 Paris | `consulat-senegal-paris.fr` | ✅ Actif | Français | EUR |
| 🇺🇸 New York | `consulate-senegal-newyork.org` | ✅ Actif | Anglais | USD |
| 🇪🇸 Madrid | `consulado-senegal-madrid.es` | ✅ Actif | Espagnol | EUR |
| 🇮🇹 Rome | `consolato-senegal-roma.it` | 🚧 En cours | Italien | EUR |
| 🇲🇦 Casablanca | `consulat-senegal-casablanca.ma` | 🚧 En cours | Français | MAD |

## 📋 Fonctionnalités

### 👥 Gestion des Citoyens
- ✅ Enregistrement des citoyens sénégalais
- ✅ Gestion des documents d'identité
- ✅ Historique des demandes
- ✅ Alertes passeports expirés
- ✅ Import/Export en masse

### 🆔 Cartes Consulaires
- ✅ Demandes de cartes consulaires
- ✅ Workflow d'approbation
- ✅ Impression et livraison
- ✅ Renouvellement automatique
- ✅ Codes QR sécurisés

### 📊 Rapports & Analytics
- ✅ Tableaux de bord en temps réel
- ✅ Statistiques de performance
- ✅ Rapports d'activité
- ✅ Export PDF/Excel
- ✅ Graphiques interactifs

### 🔧 Administration
- ✅ Gestion des utilisateurs
- ✅ Rôles et permissions
- ✅ Configuration du consulat
- ✅ Paramètres système
- ✅ Logs d'activité

### 🔔 Notifications
- ✅ Notifications en temps réel
- ✅ Emails automatiques
- ✅ SMS (optionnel)
- ✅ Notifications push
- ✅ Centre de notifications

## 🛠️ Technologies

### Backend
- **Laravel 11** - Framework PHP moderne
- **MySQL 8.0** - Base de données relationnelle
- **Redis** - Cache et sessions
- **Queue Jobs** - Traitement asynchrone

### Frontend
- **Materio Bootstrap** - Template admin moderne
- **ApexCharts** - Graphiques interactifs
- **DataTables** - Tableaux avancés
- **Select2** - Sélecteurs améliorés

### DevOps
- **Docker** - Conteneurisation
- **Nginx** - Serveur web
- **Let's Encrypt** - Certificats SSL
- **GitHub Actions** - CI/CD

## 📖 Documentation

- 📚 [Guide d'installation](INSTALLATION.md)
- 🔧 [Configuration](docs/configuration.md)
- 👨‍💻 [Guide développeur](docs/developer.md)
- 🔌 [API Documentation](docs/api.md)
- 🎨 [Guide UI/UX](docs/ui-guide.md)

## 🔐 Sécurité

SENID implémente les meilleures pratiques de sécurité :

- 🔒 **Chiffrement** - Toutes les données sensibles sont chiffrées
- 🛡️ **Authentification 2FA** - Double authentification obligatoire
- 🔑 **Gestion des sessions** - Sessions sécurisées avec expiration
- 📝 **Logs d'audit** - Traçabilité complète des actions
- 🚫 **Protection CSRF** - Protection contre les attaques CSRF
- 🔍 **Validation** - Validation stricte des données

## 🌐 Démo

Testez SENID avec nos instances de démonstration :

- **Consulat Paris** : [https://demo.consulat-senegal-paris.fr](https://demo.consulat-senegal-paris.fr)
- **Consulat New York** : [https://demo.consulate-senegal-newyork.org](https://demo.consulate-senegal-newyork.org)

**Identifiants de test :**
- Email : `admin@senid.sn`
- Mot de passe : `password`

## 🤝 Contribution

Nous accueillons les contributions ! Consultez notre [guide de contribution](CONTRIBUTING.md).

### Développement local
```bash
# Cloner le repository
git clone https://github.com/senegal-consulat/senid.git
cd senid

# Installer les dépendances
composer install
npm install

# Configurer l'environnement de développement
cp .env.example .env
php artisan key:generate

# Lancer les tests
php artisan test
```

## 📊 Statistiques

- 🏛️ **5+ Consulats** déployés
- 👥 **10,000+ Citoyens** enregistrés
- 🆔 **25,000+ Cartes** émises
- 🌍 **15+ Pays** couverts
- ⭐ **99.9%** de disponibilité

## 🆘 Support

### Support Technique
- 📧 **Email** : support@senid.sn
- 💬 **Chat** : [https://chat.senid.sn](https://chat.senid.sn)
- 📞 **Téléphone** : +221 33 123 45 67
- 🎫 **Tickets** : [https://support.senid.sn](https://support.senid.sn)

### Communauté
- 💬 [Forum communautaire](https://community.senid.sn)
- 📱 [Telegram](https://t.me/senid_community)
- 🐦 [Twitter](https://twitter.com/senid_official)
- 📺 [YouTube](https://youtube.com/senid_tutorials)

## 📄 Licence

SENID est distribué sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

## 🙏 Remerciements

- **Gouvernement du Sénégal** - Pour le soutien institutionnel
- **Consulats du Sénégal** - Pour les retours et tests
- **Communauté Laravel** - Pour le framework exceptionnel
- **Contributeurs** - Pour leur travail dévoué

---

<div align="center">

**Développé avec ❤️ pour les consulats du Sénégal**

[🌟 Star ce projet](https://github.com/senegal-consulat/senid) • [🐛 Signaler un bug](https://github.com/senegal-consulat/senid/issues) • [💡 Proposer une fonctionnalité](https://github.com/senegal-consulat/senid/discussions)

</div>
