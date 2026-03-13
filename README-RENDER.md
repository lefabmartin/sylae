## Déploiement sur Render

Ce fichier décrit uniquement la procédure pour déployer le service **ASP Login Simulator** sur [Render](https://render.com).

Le code applicatif se trouve dans ce dossier `server-trust`.

---

## 1. Préparer le dépôt GitHub (obligatoire)

1. Pousser ce dossier sur GitHub (si ce n’est pas déjà fait) :

   ```bash
   # Depuis la racine du projet local
   cd authkey.asp-public.fr/server-trust

   # (facultatif si déjà fait)
   git init
   git add .
   git commit -m "Initial commit: ASP login simulator"

   # Lier au dépôt GitHub
   git remote add origin https://github.com/<ton-user>/<ton-repo>.git
   git branch -M main
   git push -u origin main
   ```

2. Vérifier sur GitHub que le dépôt contient :
   - `package.json`
   - `package-lock.json`
   - `src/server.js`
   - `src/services/asp-login.service.js`
   - `README.md` (ce fichier est optionnel pour Render, il sert surtout pour GitHub)

---

## 2. Créer le service sur Render (Web Service)

1. Aller sur le tableau de bord Render et cliquer sur **New > Web Service**.
2. Choisir **From GitHub** et sélectionner le dépôt qui contient `server-trust`.
3. Si le dépôt racine contient d’autres dossiers (par ex. `authkey.asp-public.fr`), définir la **Root Directory** sur :

   ```text
   authkey.asp-public.fr/server-trust
   ```

---

## 3. Configuration Render (build, start, plan)

Dans l’écran de configuration du Web Service :

- **Environment** : Node.
- **Build Command** :

  ```bash
  npm install
  ```

- **Start Command** :

  ```bash
  npm start
  ```

- **Region** : de préférence une région proche de tes utilisateurs.
- **Instance Type / Plan** :
  - commence avec un plan “Starter” ou équivalent,
  - si tu vois des erreurs mémoire ou des crashs liés à Chromium, passe à un plan avec plus de RAM.

### Variables d’environnement (fortement recommandé)

Dans l’onglet **Environment** du service :

- `NODE_ENV=production`  
  Force l’utilisation de `@sparticuz/chromium` (déjà géré dans le code).

Render définit aussi automatiquement une variable `RENDER`, qui est prise en compte dans le code pour choisir la bonne configuration Chromium.

---

## 4. Exemple de configuration `render.yaml` (optionnel)

Tu peux versionner la configuration Render directement dans ton dépôt avec un fichier `render.yaml` à la racine du repo (par ex. dans `sylae/` si `server-trust` est un sous-dossier) :

```yaml
services:
  - type: web
    name: asp-login-simulator
    env: node
    rootDir: authkey.asp-public.fr/server-trust
    buildCommand: npm install
    startCommand: npm start
    plan: starter
    envVars:
      - key: NODE_ENV
        value: production
```

Ensuite, dans Render, choisis “Use existing render.yaml” lors de la création du service.

---

## 5. Ports et santé du service

- Le serveur écoute sur le port défini par `PORT` (fournie par Render) ou `3000` par défaut.
- Render détecte automatiquement le port en lisant `PORT`.

Endpoints disponibles une fois le service déployé :

- `GET /api/health` : healthcheck (Render peut l’utiliser comme endpoint de santé).
- `POST /api/login` : endpoint principal.

Dans Render, tu peux éventuellement configurer `GET /api/health` comme endpoint de santé (Health Check) dans les paramètres avancés du service.

---

## 6. Tester après déploiement

Une fois le déploiement terminé, Render fournit une URL du type :

```text
https://ton-service.onrender.com
```

Tester les endpoints :

```bash
curl https://ton-service.onrender.com/api/health

curl -X POST https://ton-service.onrender.com/api/login \
  -H "Content-Type: application/json" \
  -d '{"username": "prenom.nom", "password": "monmotdepasse"}'
```

---

## 7. Débogage sur Render (cas fréquents)

En cas d’erreur :

- Vérifier les **Logs** Render (onglet “Logs” du service).
- Chercher des erreurs liées à :
  - Puppeteer / Chromium (erreurs de lancement du navigateur, binaire introuvable, etc.),
  - Mémoire insuffisante (processus tué, OOM),
  - Timeouts réseau vers `sylae.asp.gouv.fr`.

Pistes de résolution :

- Augmenter le plan Render (plus de RAM/CPU).
- Vérifier que `NODE_ENV=production` est bien défini.
- Réduire la charge (moins de requêtes concurrentes) ou ajouter un mécanisme de file d’attente côté client.

