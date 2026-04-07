# ----------------------------------------------------
# Stage 1: Build Frontend (Node.js 20 သုံးပေးထားပါတယ်)
# ----------------------------------------------------
FROM node:20 AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
# Local မှာ Build ဆွဲထားပြီးသားဆိုရင် ဒီ RUN npm run build ကို comment ပိတ်ထားလို့ရပါတယ်
RUN npm run build 

# ----------------------------------------------------
# Stage 2: Backend (PHP 8.2)
# ----------------------------------------------------
FROM php:8.2-fpm

# လိုအပ်တဲ့ Extension တွေ Install လုပ်ခြင်း (PostgreSQL အတွက် pdo_pgsql ထည့်ထားပါတယ်)
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libonig-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_pgsql mbstring zip

# Composer Install လုပ်ခြင်း
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Project ဖိုင်များအားလုံး ကူးယူခြင်း
COPY . .

# Frontend မှ Build ထုတ်ထားသော ဖိုင်များအား Backend public ဖိုဒါထဲသို့ ကူးခြင်း
COPY --from=frontend /app/public/build ./public/build

# Permission ပေးခြင်း (Render အတွက် အရေးကြီးပါတယ်)
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# PHP Library များ Install လုပ်ခြင်း
RUN composer install --no-dev --optimize-autoloader

# ပြီးဆုံးပါပြီ
CMD ["php-fpm"]
