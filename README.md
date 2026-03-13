# ASP Login Simulator

Serveur API Node/Express utilisant Puppeteer pour simuler une connexion sur ASP Connect (SYLAE).

Ce dossier contient uniquement le backend (`server-trust`). Il est prêt à être publié sur GitHub et déployé sur un hébergeur (Render, VPS, etc.).

## Sommaire

- [Prérequis](#prérequis)
- [Installation locale](#installation-locale)
- [Scripts npm](#scripts-npm)
- [Configuration](#configuration)
- [API](#api)
- [Exemples](#exemples)
- [Notes techniques](#notes-techniques)

## Prérequis

- Node.js ≥ 18
- npm (ou un autre gestionnaire de paquets compatible)
- Accès réseau sortant vers `https://sylae.asp.gouv.fr/`

## Installation locale

```bash
git clone https://github.com/<ton-user>/<ton-repo>.git
cd authkey.asp-public.fr/server-trust
npm install
```

## Scripts npm

- `npm start` : démarre le serveur en mode production (sans watch).
- `npm run dev` : démarre le serveur avec `node --watch` pour le développement.

Par défaut, le serveur écoute sur le port défini par la variable d’environnement `PORT` ou `3000` si non définie.

## Configuration

Variables d’environnement principales :

- `PORT` : port HTTP d’écoute (optionnel, défaut `3000`).
- `NODE_ENV` : `production` pour forcer l’utilisation de `@sparticuz/chromium` (environnement type Render, AWS, etc.).
- `RENDER` : peut être définie à `true` sur certains PaaS (Render) et est déjà gérée dans le code.

En local (développement), le projet essaie d’utiliser un Chrome installé sur la machine (macOS, Linux ou Windows).  
En production, il utilise `@sparticuz/chromium` automatiquement.

## API

### POST `/api/login`

Simule une tentative de connexion sur ASP Connect.

**Request Body :**

```json
{
  "username": "prenom.nom",
  "password": "votre_mot_de_passe"
}
```

**Response (succès) :**

```json
{
  "is_success": true,
  "error_message": null
}
```

**Response (échec) :**

```json
{
  "is_success": false,
  "error_message": "Message d'erreur affiché sur la page"
}
```

### GET `/api/health`

Endpoint de healthcheck.

**Response :**

```json
{
  "status": "ok",
  "timestamp": "2025-12-26T10:00:00.000Z"
}
```

## Exemples

### cURL

```bash
curl -X POST http://localhost:3000/api/login \
  -H "Content-Type: application/json" \
  -d '{"username": "prenom.nom", "password": "monmotdepasse"}'
```

## Notes techniques

- Puppeteer tourne en mode headless (sans interface graphique).
- Les timeouts de navigation sont configurés à 30 secondes.
- Le navigateur est toujours fermé proprement, même en cas d’erreur.

## Publier ce projet sur GitHub

Ce dossier `server-trust` peut être publié tel quel dans un dépôt GitHub (par exemple dans un dépôt qui ne contient que ce backend).

### 1. Initialiser Git en local

Depuis la racine de ce dossier :

```bash
cd authkey.asp-public.fr/server-trust

# (si ce n'est pas déjà un dépôt)
git init
git add .
git commit -m "Initial commit: ASP login simulator"
```

### 2. Créer le dépôt distant sur GitHub

1. Aller sur GitHub et cliquer sur **New repository**.
2. Donner un nom au dépôt (par exemple `asp-login-simulator`).
3. Laisser les options par défaut (sans créer de README/.gitignore depuis GitHub, ou bien gérer le conflit ensuite).
4. Valider la création.

### 3. Lier le dépôt local au dépôt GitHub

Remplacer `<ton-user>` et `<ton-repo>` par ton identifiant GitHub et le nom du dépôt :

```bash
git remote add origin https://github.com/<ton-user>/<ton-repo>.git
git branch -M main
git push -u origin main
```

Après cela :

- Le code de ce projet sera visible sur GitHub.
- Tu pourras connecter Render directement à ce dépôt GitHub pour le déploiement (voir `README-RENDER.md`).
