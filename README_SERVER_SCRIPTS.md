# Scripts de démarrage du serveur SENID

## Scripts disponibles

### 1. `start-server.sh`
Script principal qui démarre le serveur Laravel sur le port 8000.
- Tue automatiquement tout processus existant sur le port 8000
- Efface les caches Laravel
- Démarre le serveur avec PHP 8.2

```bash
./start-server.sh
```

### 2. `force-start-server.sh`
Script identique à `start-server.sh` mais avec un nom plus explicite.

```bash
./force-start-server.sh
```

## Fonctionnalités

- **Port forcé à 8000** : Les scripts tuent automatiquement tout processus utilisant le port 8000 avant de démarrer
- **Nettoyage des caches** : Les caches de configuration, vues et application sont effacés à chaque démarrage
- **PHP 8.2** : Utilise spécifiquement PHP 8.2 installé via Homebrew (`/opt/homebrew/bin/php`)

## Alias recommandé

Ajoutez cet alias à votre `~/.zshrc` pour un accès rapide :

```bash
alias senid="cd '/Users/daoudafall/Documents/DEV-APP PROJETS/SENID' && ./start-server.sh"
```

Puis rechargez votre configuration :
```bash
source ~/.zshrc
```

Vous pourrez ensuite démarrer le serveur simplement avec :
```bash
senid
```

## Résolution de problèmes

Si le port 8000 est occupé et que le script ne parvient pas à le libérer :

1. Identifiez manuellement le processus :
   ```bash
   lsof -i :8000
   ```

2. Tuez le processus manuellement :
   ```bash
   kill -9 <PID>
   ```

3. Relancez le script :
   ```bash
   ./start-server.sh
   ``` 
