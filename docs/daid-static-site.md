# DAID static site integration

The Request Management Tool (RMT) container serves the Digital Accessibility and Inclusive Design (DAID) website as static files. The source remains in the [aaact-aatia/daid-anci repository](https://github.com/aaact-aatia/daid-anci); do not copy its source into this repository.

## Build and deployment

The `publish-container` workflow resolves the latest successful `Build DAID static artifact` workflow run from the DAID repository's `main` branch. It downloads only the `daid-site` Actions artifact, validates it, and copies its contents to `/var/www/html/daid/` in the RMT image. The final image contains static files only and does not require Node.js to serve DAID.

The workflow requires a `DAID_ARTIFACT_TOKEN` Actions secret. Although `aaact-aatia/daid-anci` is public, GitHub scopes the automatic `github.token` to the RMT repository. The dedicated token must have `actions:read` access to the DAID repository because downloading an artifact archive is an authenticated Actions operation. The integration still avoids depending on the repository's GitHub Pages artifact.

## Local development

Docker Compose mounts `daid-site/` at `/var/www/html/daid/`. Download the latest validated artifact before rebuilding or starting the application:

```sh
scripts/download-daid-artifact.sh
docker compose up -d --build
```

The download directory is ignored by Git. It contains generated deployment content rather than DAID source code.

## Validation

The workflow verifies that:

- `index.html`, `en/index.html`, and `fr/index.html` were extracted.
- The root file redirects to `/daid/en/`.
- Generated `href` and `src` attributes do not begin with unprefixed `/en/`, `/fr/`, or `/assets/` paths.
- The final image contains `/var/www/html/daid/index.html`.
- The running container serves the root, English, and French pages.

After deployment, test:

- `/daid/`
- `/daid/en/`
- `/daid/fr/`
- At least one nested English page, such as `/daid/en/services/`.
- At least one nested French page, such as `/daid/fr/services/`.

<div lang="fr">

## Intégration du site statique ANCI

Le conteneur de l'outil de gestion des demandes (RMT) sert le site Web d'accessibilité numérique et de conception inclusive (ANCI) sous forme de fichiers statiques. Le code source demeure dans le [dépôt aaact-aatia/daid-anci](https://github.com/aaact-aatia/daid-anci); ne copiez pas ce code source dans le présent dépôt.

## Création et déploiement

Le flux de travail `publish-container` repère la plus récente exécution réussie du flux `Build DAID static artifact` dans la branche `main` du dépôt ANCI. Il télécharge uniquement l'artefact Actions nommé `daid-site`, le valide, puis copie son contenu dans `/var/www/html/daid/` de l'image RMT. L'image finale contient seulement des fichiers statiques et n'exige pas Node.js pour servir ANCI.

Le flux de travail exige le secret Actions `DAID_ARTIFACT_TOKEN`. Même si le dépôt `aaact-aatia/daid-anci` est public, GitHub limite le jeton automatique `github.token` au dépôt RMT. Le jeton dédié doit disposer de l'accès `actions:read` au dépôt ANCI, car le téléchargement d'une archive d'artefact est une opération Actions authentifiée. L'intégration évite toujours toute dépendance à l'artefact GitHub Pages du dépôt.

## Développement local

Docker Compose monte `daid-site/` dans `/var/www/html/daid/`. Téléchargez le plus récent artefact validé avant de reconstruire ou de démarrer l'application :

```sh
scripts/download-daid-artifact.sh
docker compose up -d --build
```

Le répertoire de téléchargement est ignoré par Git. Il contient du contenu de déploiement généré et non le code source d'ANCI.

## Validation

Le flux de travail vérifie que :

- Les fichiers `index.html`, `en/index.html` et `fr/index.html` ont été extraits.
- Le fichier racine redirige vers `/daid/en/`.
- Les attributs `href` et `src` générés ne commencent pas par les chemins `/en/`, `/fr/` ou `/assets/` sans préfixe.
- L'image finale contient `/var/www/html/daid/index.html`.
- Le conteneur en cours d'exécution sert les pages racine, anglaises et françaises.

Après le déploiement, testez :

- `/daid/`
- `/daid/en/`
- `/daid/fr/`
- Au moins une page anglaise imbriquée, comme `/daid/en/services/`.
- Au moins une page française imbriquée, comme `/daid/fr/services/`.

</div>