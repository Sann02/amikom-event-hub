FROM php:8.3-cli

# Install dependencies sistem yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    sqlite3 \
    libsqlite3-dev

# Bersihkan cache apt
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install ekstensi PHP yang diperlukan Laravel & SQLite
RUN docker-php-ext-install pdo_sqlite mbstring exif pcntl bcmath gd

# Salin Composer resmi dari image Docker Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Tentukan direktori kerja di dalam container
WORKDIR /var/www/html

# Salin seluruh file proyek ke dalam container
COPY . /var/www/html

# Install dependensi PHP tanpa mode development agar lebih ringan
RUN composer install --no-dev --optimize-autoloader

# Pastikan file database SQLite tersedia
RUN mkdir -p database && touch database/database.sqlite

# Jalankan migrasi dan server Laravel menggunakan port dinamis dari Render
CMD php artisan config:cache && php artisan route:cache && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}