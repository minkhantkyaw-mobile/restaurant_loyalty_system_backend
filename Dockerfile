# Used only if Wasmer/Depot builds with this Dockerfile.
# If Wasmer Git autobuild ignores it and runs "composer install" with an empty /app,
# prefer CLI deploy: ./scripts/wasmer-prepare.sh && wasmer deploy
FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_mysql zip mbstring xml \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy first — never run composer before this
COPY composer.json composer.lock ./
COPY package.json package-lock.json ./
COPY . .

RUN test -f composer.json \
    && composer install --no-dev --optimize-autoloader --no-interaction \
    && npm ci \
    && npm run build \
    && php artisan storage:link || true \
    && chmod -R 775 storage bootstrap/cache \
    && chmod +x docker/entrypoint.sh

EXPOSE 8080

ENTRYPOINT ["docker/entrypoint.sh"]
