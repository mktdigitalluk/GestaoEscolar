FROM php:8.1-apache

# Instalar extensões necessárias
RUN docker-php-ext-install pdo pdo_mysql

# Habilitar mod_rewrite do Apache para o roteamento
RUN a2enmod rewrite

# Configurar o DocumentRoot para a pasta do projeto
ENV APACHE_DOCUMENT_ROOT /var/www/html
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Copiar arquivos do projeto para o container
COPY . /var/www/html/

# Ajustar permissões para a pasta de logs
RUN mkdir -p /var/www/html/logs && chmod -R 777 /var/www/html/logs

WORKDIR /var/www/html
