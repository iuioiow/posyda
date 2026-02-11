FROM php:8.2-apache

# Установка расширения pdo_mysql для работы с базой данных
RUN docker-php-ext-install pdo pdo_mysql

# Включение модуля rewrite для Apache (если понадобится .htaccess)
RUN a2enmod rewrite

# Копирование исходного кода в контейнер
COPY . /var/www/html/

# Установка прав (опционально, но полезно)
RUN chown -R www-data:www-data /var/www/html
