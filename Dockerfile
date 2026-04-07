# Stage 1 - Build Frontend (Vite)
FROM node:18 AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
# Vite သုံးရင် များသောအားဖြင့် 'npm run build' က 'public/build' ကို ထုတ်ပေးပါတယ်
RUN npm run build 

# Stage 2 - Backend (Laravel + PHP + Composer)
FROM php:8.2-fpm AS backend

# PostgreSQL အတွက် 'libpq-dev' နဲ့ 'pdo_pgsql' ထည့်ဖို့ လိုအပ်ပါတယ်
RUN apt-get update && apt-get install -y \
    git curl unzip libpq-dev libonig-dev libzip-dev zip \
    && docker-php-ext-install pdo pdo_pgsql mbstring zip 

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy app files
COPY . .

# Vite ရဲ့ default build folder က 'public/build' ဖြစ်ပါတယ်
# Stage 1 က build folder ကို backend ထဲ ကူးထည့်မယ်
COPY --from=frontend /app/public/build ./public/build

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader

# Permissions ပေးရန် (Render မှာ error မတက်အောင်)
RUN chown -R www-data:www-data /var/www/storage /var/www/cache

# Laravel cache clear
RUN php artisan config:clear && \
    php artisan route:clear && \
    php artisan view:clear

# Render အတွက် Web Server လိုအပ်တဲ့အတွက် php-fpm အပြင် အခြား command တစ်ခု သုံးရနိုင်ပါတယ်
# ဒါပေမဲ့ Docker အဆင်ပြေအောင် အခြေခံအနေနဲ့ ထားခဲ့ပါမယ်
CMD ["php-fpm"]