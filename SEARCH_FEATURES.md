# 🔍 Fonctionnalités de Recherche Avancée - SENID

## Vue d'ensemble

Le système SENID dispose maintenant de fonctionnalités de recherche avancée standardisées sur tous les tableaux de l'application. Ces fonctionnalités permettent aux utilisateurs de filtrer et rechercher efficacement dans les données.

## Composants Créés

### 1. Composant de Recherche Réutilisable (`search-filters.blade.php`)

Un composant Blade réutilisable qui standardise l'interface de recherche :

```blade
<x-search-filters 
    :action="route('users.index')"
    search-placeholder="Rechercher par nom, email..."
    :search-value="request('search')"
    :date-from-value="request('date_from')"
    :filters="[
        [
            'name' => 'role',
            'label' => 'Rôle',
            'width' => '3',
            'options' => [
                'admin' => 'Administrateur',
                'supervisor' => 'Superviseur',
                'agent' => 'Agent'
            ]
        ]
    ]"
/>
```

### 2. Composant de Tableau (`data-table.blade.php`)

Un composant pour les tableaux avec DataTables intégré :

```blade
<x-data-table 
    id="usersTable"
    title="Liste des Utilisateurs"
    :headers="['Nom', 'Email', 'Rôle', 'Statut', 'Actions']"
    :export-buttons="true"
>
    <!-- Contenu du tableau -->
</x-data-table>
```

### 3. Service de Recherche (`SearchService.php`)

Un service centralisé pour gérer les recherches :

```php
// Utilisation dans un contrôleur
$query = User::query();
$config = SearchService::getUsersConfig();
$query = SearchService::applyFilters($query, $request, $config);
```

## Fonctionnalités Implémentées

### 🔍 Recherche Textuelle
- Recherche dans plusieurs champs simultanément
- Support des relations (ex: `citizen.first_name`)
- Recherche insensible à la casse

### 🎛️ Filtres Avancés
- Filtres par statut, rôle, type, etc.
- Filtres de date (début/fin)
- Filtres personnalisés avec callbacks

### 📊 Tableaux Améliorés
- DataTables avec traduction française
- Tri et pagination
- Export Excel/PDF/CSV (configurable)
- Responsive design

## Tableaux avec Recherche Avancée

### 1. Utilisateurs (`/users`)
**Recherche dans :**
- Nom, email, téléphone, position

**Filtres :**
- Rôle (admin, supervisor, agent)
- Statut (actif, inactif)
- Date de création

### 2. Citoyens (`/citizens`)
**Recherche dans :**
- Prénom, nom, code citoyen
- Numéro d'enregistrement
- Email, téléphone, numéro de passeport

**Filtres :**
- Statut du passeport (valide, expire bientôt, expiré)
- Possession de cartes (avec/sans cartes)
- Date d'enregistrement

### 3. Cartes Consulaires (`/consular-cards`)
**Recherche dans :**
- Numéro de carte
- Nom du citoyen, code citoyen, email

**Filtres :**
- Statut (en attente, approuvée, imprimée, livrée, rejetée)
- Type de carte (standard, urgente, remplacement)
- Date de demande

### 4. Travaux d'Impression (`/printing/jobs`)
**Recherche dans :**
- Nom du travail
- Nom de l'utilisateur
- Nom de l'imprimante

**Filtres :**
- Statut d'impression
- Imprimante
- Utilisateur
- Date de création

### 5. Imprimantes (`/printing/printers`)
**Recherche dans :**
- Nom, description, emplacement

**Filtres :**
- Statut (active, inactive)
- Type de pilote
- Date d'ajout

## Configuration des Recherches

### Ajouter une Nouvelle Recherche

1. **Créer la configuration dans SearchService :**

```php
public static function getMyModelConfig(): array
{
    return [
        'searchFields' => ['field1', 'field2', 'relation.field'],
        'filters' => [
            'status' => ['field' => 'status'],
            'custom_filter' => [
                'callback' => function ($query, $value) {
                    // Logique personnalisée
                }
            ]
        ],
        'dateField' => 'created_at'
    ];
}
```

2. **Utiliser dans le contrôleur :**

```php
public function index(Request $request)
{
    $query = MyModel::query();
    $config = SearchService::getMyModelConfig();
    $query = SearchService::applyFilters($query, $request, $config);
    
    $results = $query->paginate(15);
    $results->appends($request->query());
    
    return view('my-model.index', compact('results'));
}
```

3. **Ajouter le composant dans la vue :**

```blade
<x-search-filters 
    :action="route('my-model.index')"
    search-placeholder="Rechercher..."
    :search-value="request('search')"
    :filters="[...]"
/>
```

## Fonctionnalités Avancées

### Export de Données
```php
// Export CSV
$csv = SearchService::export($query, 'csv', [
    'name' => 'Nom',
    'email' => 'Email',
    'created_at' => 'Date de création'
]);
```

### Recherche AJAX
Les tableaux supportent la recherche en temps réel via DataTables.

### Filtres Rapides
Boutons de filtre rapide pour les statuts courants.

### Persistance des Filtres
Les paramètres de recherche sont conservés dans l'URL et lors de la pagination.

## Bonnes Pratiques

### Performance
- Utiliser des index sur les champs de recherche
- Limiter le nombre de résultats
- Utiliser la pagination

### UX/UI
- Placeholder descriptifs
- Boutons de réinitialisation
- Indicateurs visuels des filtres actifs

### Sécurité
- Validation des entrées
- Échappement des caractères spéciaux
- Limitation des requêtes

## Exemples d'Utilisation

### Recherche Simple
```
URL: /citizens?search=jean
Résultat: Tous les citoyens avec "jean" dans le nom, prénom, email, etc.
```

### Recherche avec Filtres
```
URL: /consular-cards?search=SEN001&status=approved&card_type=urgent
Résultat: Cartes urgentes approuvées contenant "SEN001"
```

### Recherche par Date
```
URL: /users?date_from=2024-01-01&role=admin
Résultat: Administrateurs créés depuis le 1er janvier 2024
```

## Maintenance

### Ajouter un Nouveau Champ de Recherche
1. Mettre à jour la configuration dans `SearchService`
2. Ajouter l'index en base de données si nécessaire
3. Tester les performances

### Modifier un Filtre
1. Mettre à jour la configuration
2. Mettre à jour le composant de vue si nécessaire
3. Tester la compatibilité

## Support

Pour toute question ou amélioration concernant les fonctionnalités de recherche, consulter :
- Documentation Laravel pour les requêtes Eloquent
- Documentation DataTables pour les fonctionnalités avancées
- Code source dans `app/Services/SearchService.php` 
