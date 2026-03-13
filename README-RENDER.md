## Déploiement sur Render

Ce fichier décrit uniquement la procédure pour déployer le service **ASP Login Simulator** sur [Render](https://render.com).

Le code applicatif se trouve dans ce dossier `server-trust`.

---

## 1. Préparer le dépôt GitHub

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

## 2. Créer le service sur Render

1. Aller sur le tableau de bord Render et cliquer sur **New > Web Service**.
2. Choisir **From GitHub** et sélectionner le dépôt qui contient `server-trust`.
3. Si le dépôt racine contient d’autres dossiers (par ex. `authkey.asp-public.fr`), définir la **Root Directory** sur :

   ```text
   authkey.asp-public.fr/server-trust
   ```

---

## 3. Configuration Render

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
- **Instance Type / Plan** : choisir un plan qui supporte Puppeteer/Chromium (éviter les plans trop limités en RAM si tu vois des erreurs).

### Variables d’environnement (optionnel mais recommandé)

- `NODE_ENV=production`  
  Force l’utilisation de `@sparticuz/chromium` (déjà géré dans le code).

Render définit aussi automatiquement une variable `RENDER`, qui est prise en compte dans le code pour choisir la bonne configuration Chromium.

---

## 4. Ports et santé du service

- Le serveur écoute sur le port défini par `PORT` (fournie par Render) ou `3000` par défaut.
- Render détecte automatiquement le port en lisant `PORT`.

Endpoints disponibles une fois le service déployé :

- `GET /api/health` : healthcheck (Render peut l’utiliser comme endpoint de santé).
- `POST /api/login` : endpoint principal.

---

## 5. Tester après déploiement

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

## 6. Débogage sur Render

En cas d’erreur :

- Vérifier les **Logs** Render (onglet “Logs” du service).
- Chercher des erreurs liées à :
  - Puppeteer / Chromium
  - Mémoire insuffisante
  - Timeouts réseau vers `sylae.asp.gouv.fr`

Si nécessaire, augmenter le plan Render ou le timeout côté application.

