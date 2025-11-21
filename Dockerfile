FROM php:8.1-apache

# Instalar extensiones necesarias (PDO MySQL)
RUN docker-php-ext-install pdo pdo_mysql

# Copiar código (opcional, ya que lo montamos como volumen)
# COPY src/ /var/www/html/
