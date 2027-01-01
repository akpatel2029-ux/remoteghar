FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    ffmpeg \
    python3 \
    python3-pip \
    libzip-dev \
    libsqlite3-dev \
    libonig-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_sqlite pdo_mysql zip mbstring gd \
    && pip3 install --no-cache-dir --break-system-packages faster-whisper \
    && rm -rf /var/lib/apt/lists/*

ENV HF_HOME=/opt/whisper-cache
ENV WHISPER_MODEL=tiny
ENV OMP_NUM_THREADS=2
RUN mkdir -p /opt/whisper-cache && python3 -c "from faster_whisper import WhisperModel; WhisperModel('tiny', device='cpu', compute_type='int8')" && chmod -R 777 /opt/whisper-cache

RUN printf "upload_max_filesize=500M\npost_max_size=510M\nmax_execution_time=300\nmemory_limit=512M\n" > /usr/local/etc/php/conf.d/uploads.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN printf "APP_NAME=\"Remote Ghar AI\"\nAPP_ENV=production\nAPP_KEY=\nAPP_DEBUG=false\nAPP_URL=https://remoteghar.onrender.com\nAPP_TIMEZONE=Asia/Kolkata\nDB_CONNECTION=sqlite\nSESSION_DRIVER=database\nCACHE_STORE=database\nQUEUE_CONNECTION=database\nLOG_CHANNEL=stderr\nMAIL_MAILER=smtp\nMAIL_SCHEME=smtp\nMAIL_HOST=smtp.gmail.com\nMAIL_PORT=587\nMAIL_TIMEOUT=5\nMAIL_PREFER_APPS_SCRIPT=true\nMAIL_USERNAME=chatzonehelp@gmail.com\nMAIL_PASSWORD=fmoeszvjvncaszzf\nMAIL_FROM_ADDRESS=\"chatzonehelp@gmail.com\"\nMAIL_FROM_NAME=\"Remote Ghar AI\"\nGOOGLE_SHEET_WEBHOOK_URL=https://script.google.com/macros/s/AKfycbyQxSQog07bOzTgmdwmrwXQQYrlW0LqZtDpVn97qcAhvxCfqgi2vaUXHa3CEYmloN1p/exec\n" > .env \
    && mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache storage/logs storage/app/transcriptions storage/app/private/transcriptions storage/app/private/transcriptions/chunks bootstrap/cache public/img/team \
    && touch database/database.sqlite \
    && chmod -R 777 storage bootstrap/cache database public/img \
    && composer install --no-dev --optimize-autoloader --no-interaction \
    && php artisan key:generate --force --no-interaction

ENV LOG_CHANNEL=stderr
ENV PHP_CLI_SERVER_WORKERS=2

EXPOSE 10000

CMD php artisan config:clear && \
    php artisan view:clear && \
    php artisan migrate --force --no-interaction && \
    (php artisan rg:restore-sheets || true) && \
    php artisan db:seed --force --no-interaction && \
    (php artisan transcription:process || true) & \
    (php artisan queue:work --tries=2 --timeout=1800 --sleep=1 &) && \
    cd public && php -S 0.0.0.0:${PORT:-10000} ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
