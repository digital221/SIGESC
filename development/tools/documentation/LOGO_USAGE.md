# Utilisation du Logo et des Informations du Consulat

## Directives Blade Personnalisées

Le système SENID fournit des directives Blade personnalisées pour afficher facilement les informations du consulat dans toute l'application.

### Logo du Consulat

Pour afficher le logo du consulat :

```blade
<img src="@consulateLogo" alt="Logo du consulat" class="img-fluid">
```

### Nom du Consulat

Pour afficher le nom du consulat :

```blade
<h1>@consulateName</h1>
```

### Adresse Complète du Consulat

Pour afficher l'adresse complète du consulat :

```blade
<p>@consulateAddress</p>
```

## Configuration du Logo

### Logo par Défaut

Le logo par défaut utilisé est le sceau du Sénégal : `/assets/img/sceausenegal.svg`

### Changement de Logo

1. Accédez aux **Paramètres** → **Consulat**
2. Cliquez sur **"Choisir un logo"**
3. Sélectionnez votre fichier (JPG, PNG, SVG - Max 2MB)
4. Cliquez sur **"Enregistrer la configuration"**

### Formats Supportés

- **JPG/JPEG** : Pour les photos
- **PNG** : Pour les logos avec transparence
- **SVG** : Pour les logos vectoriels (recommandé)

### Taille Recommandée

- **Largeur** : 120px minimum
- **Hauteur** : 120px minimum
- **Format** : Carré ou rectangulaire
- **Résolution** : 300 DPI pour l'impression

## Exemples d'Utilisation

### Dans un en-tête de document

```blade
<div class="document-header">
    <img src="@consulateLogo" alt="Logo" style="height: 80px;">
    <div>
        <h2>@consulateName</h2>
        <p>@consulateAddress</p>
    </div>
</div>
```

### Dans une carte de visite

```blade
<div class="business-card">
    <img src="@consulateLogo" alt="Logo" class="logo">
    <h3>@consulateName</h3>
    <p>@consulateAddress</p>
    <p>{{ config('consulat.phone') }}</p>
    <p>{{ config('consulat.email') }}</p>
</div>
```

### Dans un pied de page

```blade
<footer>
    <div class="footer-logo">
        <img src="@consulateLogo" alt="Logo" style="height: 40px;">
    </div>
    <div class="footer-info">
        <p>&copy; {{ date('Y') }} @consulateName</p>
        <p>@consulateAddress</p>
    </div>
</footer>
```

## Configuration Avancée

### Accès Direct aux Paramètres

Vous pouvez également accéder directement aux paramètres du consulat :

```blade
{{ config('consulat.name') }}
{{ config('consulat.city') }}
{{ config('consulat.country') }}
{{ config('consulat.phone') }}
{{ config('consulat.email') }}
{{ config('consulat.website') }}
{{ config('consulat.consul_name') }}
{{ config('consulat.consul_title') }}
```

### Méthode Helper

Pour des besoins spécifiques, utilisez la méthode helper :

```php
use App\Models\Setting;

$logoUrl = Setting::getConsulateLogoUrl();
$consulateName = Setting::getValue('consulat_name');
```

## Notes Importantes

1. **Cache** : Les paramètres sont mis en cache pendant 1 heure pour optimiser les performances
2. **Fallback** : Si aucun logo n'est configuré, le sceau du Sénégal est utilisé par défaut
3. **Sécurité** : Seuls les formats d'image autorisés peuvent être téléchargés
4. **Stockage** : Les logos téléchargés sont stockés dans `storage/app/public/consulat/`

## Dépannage

### Le logo ne s'affiche pas

1. Vérifiez que le fichier existe dans `/assets/img/sceausenegal.svg`
2. Assurez-vous que les permissions de lecture sont correctes
3. Videz le cache avec `php artisan cache:clear`

### Le logo téléchargé ne s'affiche pas

1. Vérifiez que le lien symbolique storage existe : `php artisan storage:link`
2. Vérifiez les permissions du dossier `storage/app/public/consulat/`
3. Assurez-vous que le fichier a été correctement téléchargé

### Les directives Blade ne fonctionnent pas

1. Vérifiez que `BladeServiceProvider` est enregistré dans `config/app.php`
2. Videz le cache des vues avec `php artisan view:clear`
3. Redémarrez le serveur web 
