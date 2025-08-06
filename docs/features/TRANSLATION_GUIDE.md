# Guide de Traduction SENID

## Vue d'ensemble
L'application SENID est configurée pour fonctionner en français. Les fichiers de traduction sont organisés par domaine fonctionnel.

## Structure des fichiers de traduction

```
lang/fr/
├── app.php          # Termes généraux de l'application
├── auth.php         # Messages d'authentification
├── cards.php        # Cartes consulaires
├── citizens.php     # Citoyens
├── menu.php         # Navigation et menus
├── messages.php     # Messages système
├── pagination.php   # Pagination
├── passwords.php    # Mots de passe
└── validation.php   # Messages de validation
```

## Utilisation dans les vues Blade

### Traduction simple
```blade
{{ __('app.dashboard') }}                    // Affiche: Tableau de bord
{{ __('citizens.create') }}                  // Affiche: Nouveau citoyen
{{ __('cards.status.pending') }}             // Affiche: En attente
```

### Traduction avec paramètres
```blade
{{ __('messages.success.created', ['item' => 'Le citoyen']) }}  // Affiche: Le citoyen créé avec succès.
{{ __('messages.time.days_ago', ['count' => 5]) }}              // Affiche: Il y a 5 jours
```

### Traduction avec choix (pluriel)
```blade
{{ trans_choice('messages.items', 1) }}      // Affiche: 1 élément
{{ trans_choice('messages.items', 5) }}      // Affiche: 5 éléments
```

## Utilisation dans les contrôleurs

```php
// Message simple
return redirect()->route('citizens.index')
    ->with('success', __('citizens.created_success'));

// Message avec paramètres
return redirect()->back()
    ->with('error', __('messages.error.not_found', ['item' => 'Le citoyen']));
```

## Utilisation dans JavaScript

### Configuration dans la vue
```blade
<script>
    window.translations = {
        confirm_delete: "{{ __('messages.confirm.delete') }}",
        loading: "{{ __('messages.info.loading') }}",
        error: "{{ __('app.error') }}"
    };
</script>
```

### Utilisation dans le JavaScript
```javascript
if (confirm(window.translations.confirm_delete)) {
    // Supprimer l'élément
}
```

## Ajout de nouvelles traductions

1. **Identifier le fichier approprié** :
   - `app.php` : Termes généraux
   - `citizens.php` : Spécifique aux citoyens
   - `cards.php` : Spécifique aux cartes
   - `messages.php` : Messages système

2. **Ajouter la traduction** :
```php
// Dans lang/fr/citizens.php
return [
    // ... traductions existantes
    'new_field' => 'Nouveau champ',
];
```

3. **Utiliser dans la vue** :
```blade
{{ __('citizens.new_field') }}
```

## Conventions de nommage

1. **Clés en snake_case** : `first_name`, `birth_date`
2. **Structure hiérarchique** : `status.pending`, `messages.success.created`
3. **Préfixe par contexte** : `citizens.`, `cards.`, `menu.`

## Traductions manquantes

Si une traduction est manquante, Laravel affichera la clé elle-même. Par exemple :
- `{{ __('citizens.missing_key') }}` affichera `citizens.missing_key`

Pour éviter cela, toujours vérifier que la traduction existe avant de l'utiliser.

## Exemples pratiques

### Formulaire de citoyen
```blade
<label>{{ __('citizens.first_name') }}</label>
<input type="text" placeholder="{{ __('citizens.first_name') }}" required>
<small>{{ __('messages.form.required') }}</small>
```

### Message de succès
```blade
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
```

### Tableau avec pagination
```blade
<p>{{ __('app.showing') }} {{ $citizens->firstItem() }} {{ __('app.to') }} {{ $citizens->lastItem() }} {{ __('app.of') }} {{ $citizens->total() }} {{ __('app.entries') }}</p>
```

## Maintenance

1. **Vérifier régulièrement** les traductions manquantes dans les logs
2. **Maintenir la cohérence** entre les différents fichiers
3. **Documenter** les nouvelles traductions ajoutées
4. **Tester** l'affichage après ajout de traductions 
