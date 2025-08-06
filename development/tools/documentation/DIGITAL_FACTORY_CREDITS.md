# 🏢 Digital Factory - Crédits de Développement SENID

## 📋 Informations de l'Entreprise

**Nom de l'entreprise :** Digital Factory  
**Email :** infos@digitalfactory.sn  
**Site web :** https://www.digitalfactory.sn  

## 🎯 Intégration des Crédits

Les crédits de développement de Digital Factory ont été intégrés dans tous les layouts et pages principales de l'application SENID pour reconnaître le travail de développement.

## 📄 Fichiers Modifiés

### 1. Layout Principal - `resources/views/layouts/sections/footer/footer.blade.php`
```html
<div class="d-none d-lg-inline-block">
  <span class="text-muted me-3">Développé par</span>
  <a href="https://www.digitalfactory.sn" target="_blank" class="footer-link me-3 fw-medium">
    <strong>Digital Factory</strong>
  </a>
  <a href="mailto:infos@digitalfactory.sn" class="footer-link">
    <i class="tf-icons mdi mdi-email me-1"></i>Contact
  </a>
</div>
```

### 2. Layout Admin - `resources/views/layouts/admin.blade.php`
```html
<div>
  <span class="text-muted me-4">Développé par</span>
  <a href="https://www.digitalfactory.sn" target="_blank" class="footer-link me-4">
    <strong>Digital Factory</strong>
  </a>
  <a href="mailto:infos@digitalfactory.sn" class="footer-link">
    <i class="bx bx-envelope me-1"></i>Contact
  </a>
</div>
```

### 3. Layout Authentification - `resources/views/layouts/authLayout.blade.php`
```html
<footer class="text-center py-3">
  <div class="container">
    <div class="text-muted small">
      © {{ date('Y') }} SENID - Développé par 
      <a href="https://www.digitalfactory.sn" target="_blank" class="text-decoration-none fw-medium">
        <strong>Digital Factory</strong>
      </a>
    </div>
  </div>
</footer>
```

### 4. Page d'Accueil - `resources/views/welcome.blade.php`
```html
<p class="text-white-50 small">
  Développé par <a href="https://www.digitalfactory.sn" target="_blank" class="text-white text-decoration-none fw-medium">
    <strong>Digital Factory</strong>
  </a>
</p>
<p class="text-white-50 small mb-0">
  <a href="mailto:infos@digitalfactory.sn" class="text-white-50 text-decoration-none">
    <i class="bx bx-envelope me-1"></i>infos@digitalfactory.sn
  </a>
</p>
```

## 🎨 Styles Appliqués

- **Liens cliquables** vers le site web Digital Factory
- **Email de contact** avec icône
- **Mise en forme cohérente** avec le design de l'application
- **Responsive design** adapté à tous les écrans
- **Couleurs harmonisées** avec la charte graphique SENID

## 📱 Visibilité

Les crédits Digital Factory sont visibles sur :
- ✅ **Toutes les pages authentifiées** (footer principal)
- ✅ **Pages d'administration** (layout admin)
- ✅ **Pages de connexion/inscription** (layout auth)
- ✅ **Page d'accueil publique** (welcome page)

## 🔗 Liens Fonctionnels

- **Site web :** https://www.digitalfactory.sn (s'ouvre dans un nouvel onglet)
- **Email :** infos@digitalfactory.sn (ouvre le client email par défaut)

## ✅ Statut d'Intégration

| Layout | Statut | Emplacement |
|--------|--------|-------------|
| Footer principal | ✅ **INTÉGRÉ** | Bas de page, visible sur desktop |
| Layout admin | ✅ **INTÉGRÉ** | Footer avec liens cliquables |
| Layout auth | ✅ **INTÉGRÉ** | Footer centré sous les formulaires |
| Page d'accueil | ✅ **INTÉGRÉ** | Footer avec contact email |

---

**Date d'intégration :** 26 Mai 2025  
**Version :** 1.0.0  
**Système :** SENID - Développé par Digital Factory 
