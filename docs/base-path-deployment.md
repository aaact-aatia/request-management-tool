# RMT base path deployment

RMT is served below the public application path configured by `APP_BASE_PATH`. The current default is:

```text
APP_BASE_PATH=/rmt-ogd
```

`APP_BASE_URL` and `APP_BASE_PATH` have separate responsibilities:

- `APP_BASE_URL` is the externally visible origin, such as `https://example.canada.ca`. Set it when generated absolute URLs cannot rely on the request host.
- `APP_BASE_PATH` is the route prefix, such as `/rmt-ogd`. It must begin with `/` and may contain letters, numbers, underscores, hyphens, and additional path separators.

## Local development

Set `APP_BASE_PATH=/rmt-ogd` in the local environment and start the containers:

```sh
docker compose up -d --build
```

The bilingual homepage is available at `http://localhost:8080/rmt-ogd/`. Requests to `http://localhost:8080/` redirect to that path.

## Container routing

The entry point validates `APP_BASE_PATH` and generates the Apache virtual-host configuration at container startup. Apache maps the prefix to `/var/www/html/` and uses an empty document root for other paths. This keeps the RMT PHP files unchanged on disk while exposing them only below the configured route.

## Gateway and Azure deployment

Configure the later Shared Application Platform and Gateway to forward `/rmt-ogd` and `/rmt-ogd/*` unchanged to the RMT App Service. The gateway must not strip the prefix because RMT generates links and redirects with it.

Set `APP_BASE_PATH=/rmt-ogd` in the App Service application settings. Set `APP_BASE_URL` to the external origin only if the deployment needs absolute URLs. The entry point uses a `/rmt-ogd` default when the setting is absent.

No separate Azure virtual directory or static-site configuration is required for this application.

## Validation

After deployment, verify:

- `/` redirects to `/rmt-ogd/`.
- `/rmt-ogd/` displays the bilingual homepage.
- `/rmt-ogd/openrequest.php?lang=en` and `?lang=fr` load.
- CSS, JavaScript, forms, AJAX endpoints, downloads, redirects, sign-in, and authenticated routes remain below `/rmt-ogd/`.
- Direct requests below the domain root do not expose RMT pages.
