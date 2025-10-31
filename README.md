### Phalcon 6 Development Skeleton (Recommended Defaults)

This is a batteries-included Phalcon skeleton for local development with Docker.

What you get out of the box:
- PHP 8.3 + Phalcon 6 (via PECL), PSR, Redis extension
- Docker Compose stack: Nginx, PHP-FPM, MySQL 8, Redis 7
- Multi-module app: `web` (Volt views) + `api` (JSON, versioned routes)
- Environment config via `.env` (see `.env.example`)
- Testing: Codeception
- Static analysis: PHPStan
- Style: PHP-CS-Fixer
- OpenAPI (Swagger) spec for the API
- GitHub Actions CI: build, lint, tests
- Makefile helpers

#### Prerequisites
- Docker and Docker Compose
- Make (optional) for shortcuts

#### Quick start
1. Create your environment file:
   ```bash
   cp .env.example .env
   ```
2. Start the stack and install dependencies:
   ```bash
   make up
   docker compose exec php composer install
   ```
3. Open your browser:
   - Web module (home): http://localhost:8080/
   - API health check: http://localhost:8080/api/v1/health
   - OpenAPI spec: http://localhost:8080/openapi.yaml

#### Project structure
```
app/
  config/           # services, routes, config
  modules/
    web/
      controllers/
      views/
      Module.php
    api/
      controllers/
        V1/
      Module.php
  public/           # document root (index.php, openapi.yaml)
  bootstrap.php

docker/
  php/ (Dockerfile, php.ini)
  nginx/ (nginx.conf)

storage/
  cache/
  logs/
```

Note: `storage/*` is created automatically by Composer scripts on `install`/`update`.

#### Useful commands
- Start/stop:
  ```bash
  make up
  make down
  ```
- Tail logs:
  ```bash
  make logs
  ```
- Shell into PHP container:
  ```bash
  make sh
  ```
- Run tests:
  ```bash
  make test
  ```
- Lint & fix:
  ```bash
  make lint
  make fix
  ```

#### Configuration
Edit `.env` to adjust database credentials, Redis connection, and app settings. Defaults are set for the Docker network (`mysql`, `redis` service names).

MySQL environment variables are passed to the MySQL container from `.env` as well.

#### CI (GitHub Actions)
On pushes/PRs to `main` or `master`, the CI workflow will:
- Build the containers
- Install dependencies
- Lint with PHPStan
- Run Codeception tests

#### Notes
- Nginx serves from `app/public`. Place your public assets and `index.php` there.
- API routes are versioned under `/api/v1`. A sample `HealthController` is provided.
- Volt templates are enabled for the web module. A minimal homepage template is included.

#### Troubleshooting
- Port conflicts: change `8080:80` in `docker-compose.yml`.
- Slow start for MySQL: initial boot can take a few seconds. If tests fail on CI due to timing, consider adding a wait-for script.
- Phalcon extension version: Dockerfile pins `phalcon-6.0.4` via PECL. Update as needed.
